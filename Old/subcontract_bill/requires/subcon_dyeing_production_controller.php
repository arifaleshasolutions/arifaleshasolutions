<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
include('../../includes/common.php');
$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
$machine_name=return_library_array( "select machine_no,id from  lib_machine_name where is_deleted=0", "id", "machine_no");


if ($action=="load_drop_floor")
{
	$data=explode('_',$data);
	$com=$data[0];
	$loc=$data[1];
	echo create_drop_down( "cbo_floor", 135, "select id, floor_name from lib_prod_floor where status_active=1 and is_deleted=0 and company_id='$data[0]' and production_process=3 order by floor_name","id,floor_name", 1, "-- Select Floor --", $selected,"load_drop_down( 'requires/subcon_dyeing_production_controller', document.getElementById('cbo_company_id').value+'**'+this.value, 'load_drop_machine', 'machine_td' );" );     	 
	exit();
}

if ($action=="load_drop_machine")
{
	$floor_arr=return_library_array( "select id,floor_name from  lib_prod_floor",'id','floor_name');
	$data=explode('**',$data);
	$com=$data[0];
	$floor=$data[1];
	if($db_type==0)
	{
		$sql="select id, concat(machine_no, '-', brand) as machine_name from lib_machine_name where category_id=2 and company_id=$com and floor_id=$floor and status_active=1 and is_deleted=0 and is_locked=0 order by machine_name";
	}
	else if($db_type==2)
	{
		$sql="select id, machine_no || '-' || brand as machine_name from lib_machine_name where category_id=2 and company_id=$com and floor_id=$floor and status_active=1 and is_deleted=0 and is_locked=0 order by machine_name";
	}
	
	echo create_drop_down( "cbo_machine_name", 135, $sql,"id,machine_name", 1,"-- Select Machine --", $selected, "get_php_form_data(document.getElementById('cbo_company_id').value+'**'+document.getElementById('cbo_floor').value+'**'+this.value, 'populate_data_from_machine', 'requires/subcon_dyeing_production_controller' );","" );
	exit();
}

if ($action=="populate_data_from_machine")
{ 
	$floor_arr=return_library_array( "select id,floor_name from  lib_prod_floor",'id','floor_name');
	$ex_data=explode('**',$data);
	
	//echo "select id, floor_id, machine_group from lib_machine_name where id=$ex_data[2] and category_id=2 and company_id=$ex_data[0] and  floor_id=$ex_data[1] and status_active=1 and is_deleted=0 group by id";
	 $sql_res="select id, floor_id, machine_group from lib_machine_name where id=$ex_data[2] and category_id=2 and company_id=$ex_data[0] and  floor_id=$ex_data[1] and status_active=1 and is_deleted=0";
	$nameArray=sql_select($sql_res);
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('txt_machine_no').value 			= '".$floor_arr[$row[csf("floor_id")]]."';\n";
		echo "document.getElementById('txt_mc_group').value 			= '".$row[csf("machine_group")]."';\n";
	}
	exit();
}

if ($action=="batch_number_popup")
{
	echo load_html_head_contents("Batch Number Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
?>
	<script>
		function js_set_value(id)
		{ 
			$('#hidden_batch_id').val(id);
			parent.emailwindow.hide();
		}
    </script>
    </head>
    <body>
    <div align="center" style="width:800px;">
        <form name="searchbatchnofrm"  id="searchbatchnofrm">
            <fieldset style="width:790px;">
            <legend>Enter search words</legend>
                <table cellpadding="0" cellspacing="0" width="770" border="1" rules="all" class="rpt_table">
                    <thead>
                        <th width="200px">Batch Date Range</th>
                        <th width="160px">Search By</th>
                        <th id="search_by_td_up" width="180">Enter Batch No</th>
                        <th>
                            <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                            <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                            <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" class="text_boxes" value="">
                        </th>
                    </thead>
                    <tr>
                        <td align="center">
                            <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px;">To<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px;">
                        </td>
                        <td align="center" width="160px">
                            <?
                                $search_by_arr=array(1=>"Batch No",2=>"Color");
                                $dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";
                                echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                            ?>
                        </td>
                        <td align="center" id="search_by_td" width="140px">
                            <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_common" id="txt_search_common" />
                        </td>
                        <td align="center">
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_company_id').value, 'create_batch_search_list_view', 'search_div', 'subcon_dyeing_production_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                    </tr>
                </table>
                <table width="100%" style="margin-top:5px;">
                    <tr>
                        <td colspan="5">
                            <div style="width:100%; margin-left:3px;" id="search_div" align="left"></div>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </form>
    </div>
    </body>
    <script src="../../includes/functions_bottom.js" type="text/javascript"></script>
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

	$po_num=array();
	if($db_type==2)
	{	
		if ($start_date!="" &&  $end_date!="") $batch_date_con = " and batch_date between '".change_date_format($start_date, "yyyy-mm-dd", "-",1)."' and '".change_date_format($end_date, "mm-dd-yyyy", "-",1)."'"; else $batch_date_con ="";
		$sql_po=sql_select("select id, job_no_mst, listagg(cast(order_no as varchar2(4000)),',') within group (order by order_no) as order_no from subcon_ord_dtls where status_active=1 and is_deleted=0 group by id, job_no_mst");
	}
	if($db_type==0)
	{	
		if ($start_date!="" &&  $end_date!="") $batch_date_con = " and batch_date between '".change_date_format($start_date, "yyyy-mm-dd", "-",1)."' and '".change_date_format($end_date, "yyyy-mm-dd", "-")."'"; else $batch_date_con ="";
		$sql_po=sql_select("select id, job_no_mst, order_no from subcon_ord_dtls where status_active=1 and is_deleted=0 group by id, job_no_mst, order_no");
	}
		
	foreach($sql_po as $row_po_no)
	{
		$po_num[$row_po_no[csf('id')]]['po_no']=$row_po_no[csf('order_no')];
		$po_num[$row_po_no[csf('id')]]['job_no_mst']=$row_po_no[csf('job_no_mst')];
	} 

	if(trim($data[0])!="")
	{
		if($search_by==1)
			$search_field_cond="and batch_no like '$search_string'";
		else
			$search_field_cond="and color_id in(select id from lib_color where color_name like '$search_string')";
	}
	else
	{
		$search_field_cond="";
	}
	
	$sql = "select id, batch_no, batch_date, batch_weight, extention_no, color_id from pro_batch_create_mst where entry_form=36 and company_id=$company_id and status_active=1 and is_deleted=0 $search_field_cond $date_cond"; 
	//echo $sql;//die;
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="750" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="100">Batch No</th>
                <th width="80">Extention No</th>
                <th width="80">Batch Date</th>
                <th width="90">Batch Qnty</th>
                <th width="115">Job No</th>
                <th width="80">Color</th>
                <th>Po No</th>
            </thead>
        </table>
        <div style="width:770px; overflow-y:scroll; max-height:230px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="750" class="rpt_table" id="tbl_list_search" >
            <?
				$i=1;
					if($db_type==0) $select_group="group by a.id"; 
					else if($db_type==2) $select_group="group by a.id,a.order_no,a.job_no_mst";
					else $select_group="";//defined Later		
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					
					$po_no='';
					//echo $selectResult['re_dyeing_from'];die;
					if($selectResult[csf('re_dyeing_from')]==0)
					{	
/*					if($selectResult[csf('id')]!='' || $selectResult[csf('id')]!=0)
					{
						//$sql_po="select a.order_no as po_no,a.job_no_mst from subcon_ord_dtls a, pro_batch_create_dtls b where a.id=b.po_id and b.mst_id='".
						//$selectResult[csf('id')]."' and b.status_active=1 and b.is_deleted=0 $select_group";
						//echo $sql_po;
						//$poArray=sql_select( $sql_po );
						//if($db_type==0) $select_group_row=" order by id desc limit 1"; 
						//else if($db_type==2) $select_group_row="and  rownum<=1 order by id desc";
						//else $select_group_row="";//defined Later	
						
						foreach ($poArray as $row1)
						{
							if($po_no=='') $po_no=$row1[csf('po_no')]; else $po_no.=",".$row1[csf('po_no')];
						}
					}
*/					
						$po_no=implode(",",array_unique(explode(",",$po_num[$selectResult[csf('id')]]['po_no'])));
						?>
						<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>)"> 
							<td width="40" align="center"><? echo $i; ?></td>	
							<td width="100"><p><? echo $selectResult[csf('batch_no')]; ?></p></td>
                            <td width="80"><p><? if($selectResult[csf('extention_no')]!=0) echo $selectResult[csf('extention_no')]; ?></p></td>
							<td width="80"><? echo change_date_format($selectResult[csf('batch_date')]); ?></td>
							<td width="90" align="right"><? echo $selectResult[csf('batch_weight')]; ?></td> 
                            <td width="115"><p><? echo $po_num[$selectResult[csf('id')]]['job_no_mst']; ?></p></td>
							<td width="80"><p><? echo $color_arr[$selectResult[csf('color_id')]]; ?></p></td>
							<td><? echo $po_no; ?></td>	
						</tr>
						<?
						$i++;
					}
					else
					{ 
						 $sql_re= "select id, batch_no, batch_date, batch_weight, MAX(extention_no) as extention_no, color_id from pro_batch_create_mst where entry_form=36 and status_active=1 and is_deleted=0 and id='".$selectResult[csf('id')]."' $select_group_row  ";
						$dataArray=sql_select( $sql_re );
						if($db_type==0) $select_group_re="group by a.id"; 
						else if($db_type==2) $select_group_re="group by a.id, a.po_number, a.job_no_mst";
						else $select_group_re="";//defined Later	
						foreach($dataArray as $row)
						{
							if($row[csf('re_dyeing_from')]==0)
							{
/*								$sql_po="select a.order_no as po_no, a.job_no_mst from subcon_ord_dtls a, pro_batch_create_dtls b where a.id=b.po_id and 
								b.mst_id='".$row[csf('id')]."' and b.status_active=1 and b.is_deleted=0 $select_group_re";
								$poArray=sql_select( $sql_po );
								foreach ($poArray as $row2)
								{
									if($po_no=='') $po_no=$row2[csf('po_no')]; else $po_no.=",".$row2[csf('po_no')];
								}*/
								$po_no=implode(",",array_unique(explode(",",$po_num[$selectResult[csf('id')]]['po_no'])));
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>)"> 
									<td width="40" align="center"><? echo $i; ?></td>	
									<td width="100"><p><? echo $selectResult[csf('batch_no')]; ?></p></td>
									<td width="80"><p><? if($selectResult[csf('extention_no')]!=0) echo $selectResult[csf('extention_no')]; ?></p></td>
									<td width="80"><? echo change_date_format($selectResult[csf('batch_date')]); ?></td>
									<td width="90" align="right"><? echo $selectResult[csf('batch_weight')]; ?></td> 
								
                                    <td width="115"><p><? echo $po_num[$selectResult[csf('id')]]['job_no_mst']; ?></p></td>
									<td width="80"><p><? echo $color_arr[$selectResult[csf('color_id')]]; ?></p></td>
									<td><? echo $po_no; ?></td>	
								</tr>
								<?
								$i++;
							}
						}
					}
				}
			?>
            </table>
        </div>
	</div>           
<?
exit();
}

if($action=='populate_data_from_batch')
{ 
	$ex_data=explode('_',$data);
	$load_unload=$ex_data[0];
	$batch_id=$ex_data[1]; 
	$batch_no=$ex_data[2]; 
	$ltb_btb=array(1=>'BTB',2=>'LTB');
	if($db_type==0) $select_field1="order by a.id"; 
	else if($db_type==2) $select_field1="group by a.id, a.batch_no, a.batch_weight, a.color_id, a.booking_without_order order by a.id";
	else $select_field="";//defined Later
	
	if($db_type==0) $select_list="group_concat(distinct(b.po_id)) as po_id"; 
	else if($db_type==2) $select_list=" listagg(b.po_id,',') within group (order by b.po_id) as po_id";

				
	if($batch_no!='')
	{ 
		//echo "select a.id as id, a.batch_no, a.batch_weight, Max(a.extention_no) as extention_no, a.color_id, sum(b.batch_qnty) as batch_qnty,  $select_field"."_concat(distinct(b.po_id)) as po_id from pro_batch_create_mst a,pro_batch_create_dtls b where a.id='$batch_id' and a.id=b.mst_id $select_field1";
		$data_array=sql_select("select a.id as id, a.batch_no, a.batch_weight, Max(a.extention_no) as extention_no, a.color_id, $select_list, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a,pro_batch_create_dtls b where a.id='$batch_id' and a.id=b.mst_id $select_field1");
	}
	else
	{
		//echo "select a.id as id,a.batch_no, a.batch_weight,Max(a.extention_no) as extention_no, a.color_id, sum(b.batch_qnty) as batch_qnty, $select_field"."_concat(distinct(b.po_id)) as po_id from pro_batch_create_mst a,pro_batch_create_dtls b where a.id='$batch_id' and a.id=b.mst_id  $select_field1";
		$data_array=sql_select("select a.id as id,a.batch_no, a.batch_weight,Max(a.extention_no) as extention_no, a.color_id,  $select_list, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a,pro_batch_create_dtls b where a.id='$batch_id' and a.id=b.mst_id  $select_field1");
	}
	if($db_type==0) $select_f_group=""; 
	else if($db_type==2) $select_f_group="group by a.job_no_mst, b.party_id";
	else $select_f_group="";//defined Later			
	foreach ($data_array as $row)
	{ 
		$pro_id=implode(",",array_unique(explode(",",$row[csf('po_id')])));
		echo "document.getElementById('txt_batch_no').value 				= '".$row[csf("batch_no")]."';\n";
		
		echo "document.getElementById('hidden_batch_id').value 				= '".$row[csf("id")]."';\n";	
		echo "document.getElementById('txt_batch_ID').value 				= '".$row[csf("id")]."';\n";
		echo "document.getElementById('txt_color').value 					= '".$color_arr[$row[csf("color_id")]]."';\n";
		echo "document.getElementById('txt_ext_id').value 					= '".$row[csf("extention_no")]."';\n";
		if ($db_type==2)
		{
			//echo "select listagg(cast(a.order_no as varchar(500)),',') within group (order by a.order_no) as po_no, a.job_no_mst, b.party_id from subcon_ord_dtls a, subcon_ord_mst b where a.job_no_mst=b.subcon_job and a.id in(".$row[csf('po_id')].") and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 $select_f_group";
			$result_job=sql_select("select listagg(cast(a.order_no as varchar(500)),',') within group (order by a.order_no) as po_no, a.job_no_mst, b.party_id from subcon_ord_dtls a, subcon_ord_mst b where a.job_no_mst=b.subcon_job and a.id in(".$pro_id.") and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 $select_f_group");
		}
		elseif ($db_type==0)
		{
			$result_job=sql_select("select group_concat(distinct(a.order_no)) as po_no, a.job_no_mst, b.party_id from subcon_ord_dtls a, subcon_ord_mst b where a.job_no_mst=b.subcon_job and a.id in(".$pro_id.") and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 $select_f_group");
		}
		$order_no=implode(",",array_unique(explode(",",$result_job[0][csf("po_no")])));
		echo "document.getElementById('txt_buyer').value 				= '".$buyer_arr[$result_job[0][csf("party_id")]]."';\n";
		echo "document.getElementById('txt_job_no').value 				= '".$result_job[0][csf("job_no_mst")]."';\n";
		echo "document.getElementById('txt_order_no').value 			= '".$order_no."';\n";
		$sql_batch_d=sql_select("select id, batch_id, batch_no, process_end_date, end_hours, end_minutes, machine_id, floor_id, process_id, ltb_btb_id, remarks from pro_fab_subprocess where batch_id='$batch_id' and entry_form=38 and load_unload_id=1");
		foreach($sql_batch_d as $dyeing_d)
		{
			echo "document.getElementById('txt_dying_started').value = '".change_date_format($dyeing_d[csf("process_end_date")])."';\n";
			echo "document.getElementById('txt_dying_end_load').value = '".$dyeing_d[csf("end_hours")].':'.$dyeing_d[csf("end_minutes")]."';\n";
			echo "document.getElementById('txt_ltb_btb').value	= '".$ltb_btb[$dyeing_d[csf("ltb_btb_id")]]."';\n";
		}
		//exit();
	}
	if($db_type==0) $select_group_row1=" order by id desc limit 0,1"; 
	else if($db_type==2) $select_group_row1="and  rownum>=1 order by id desc";//order by id desc limit 0,1
	else $select_group_row1="";
	if($load_unload==1)
	{ 
		//echo "select id, batch_no, batch_id, process_end_date, load_unload_id, end_hours, end_minutes, machine_id, floor_id, process_id, ltb_btb_id, water_flow_meter, result, remarks from pro_fab_subprocess where batch_id='$batch_id' and entry_form=38 and load_unload_id in(1) ";
		$sql_batch=sql_select("select id, batch_no, batch_id, process_end_date, load_unload_id, end_hours, end_minutes, machine_id, floor_id, process_id, ltb_btb_id, water_flow_meter, result, remarks from pro_fab_subprocess where batch_id='$batch_id' and entry_form=38 and load_unload_id in(1) ");
	}
	else if($load_unload==2)
	{ 
		$sql_batch=sql_select("select id, batch_no, batch_id, process_end_date, production_date, load_unload_id, end_hours, end_minutes, machine_id, floor_id, process_id, ltb_btb_id, water_flow_meter, result, remarks from pro_fab_subprocess where batch_id='$batch_id' and entry_form=38 and load_unload_id in(2,1) $select_group_row1");
		//echo "select id, batch_no, batch_id, process_end_date, load_unload_id, end_hours, end_minutes, machine_id, floor_id, process_id, ltb_btb_id, water_flow_meter, result, remarks from pro_fab_subprocess where batch_id='$batch_id' and entry_form=38 and load_unload_id in(2,1) $select_group_row1";
	}
		 
	foreach($sql_batch as $r_batch)
	{
		if($load_unload==1) //Load
		{
			if($r_batch[csf('load_unload_id')]==1)
			{
				echo "document.getElementById('txt_update_id').value 				= '".$r_batch[csf("id")]."';\n";	
			}
			else
			{
				echo "document.getElementById('txt_update_id').value 				= '';\n";
			}
			echo "document.getElementById('txt_process_start_date').value 			= '".change_date_format($r_batch[csf("process_end_date")])."';\n";
			echo "document.getElementById('cbo_sub_process').value 					= '".$r_batch[csf("process_id")]."';\n";
			echo "set_multiselect('cbo_sub_process','0','1','".$r_batch[csf('process_id')]."','0');\n";
			echo "document.getElementById('cbo_ltb_btb').value						= '".$r_batch[csf("ltb_btb_id")]."';\n";
			echo "document.getElementById('txt_water_flow').value					= '".$r_batch[csf("water_flow_meter")]."';\n";
			echo "document.getElementById('txt_start_minutes').value				= '".$r_batch[csf("end_minutes")]."';\n";
			echo "document.getElementById('txt_start_hours').value					= '".$r_batch[csf("end_hours")]."';\n";
			echo "document.getElementById('cbo_floor').value 						= '".$r_batch[csf("floor_id")]."';\n";
			echo "load_drop_down( 'requires/subcon_dyeing_production_controller', document.getElementById('cbo_company_id').value+'**'+".$r_batch[csf("floor_id")].", 'load_drop_machine', 'machine_td' );\n";
			echo "document.getElementById('cbo_machine_name').value = '".$r_batch[csf("machine_id")]."';\n";
			echo "document.getElementById('txt_remarks').value	= '".$r_batch[csf("remarks")]."';\n";
		
			if($r_batch[csf("id")]!=0)
			{
				echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_pro_fab_subprocess',1);\n"; 	
			}
			else
			{
				echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_pro_fab_subprocess',0);\n"; 		
			}
		}
		else if($load_unload==2) //Unload
		{ 
			echo "document.getElementById('cbo_sub_process').value 		= '".$r_batch[csf("process_id")]."';\n";
			echo "set_multiselect('cbo_sub_process','0','1','".$r_batch[csf('process_id')]."','0');\n";
			echo "document.getElementById('cbo_ltb_btb').value		= '".$r_batch[csf("ltb_btb_id")]."';\n";
			echo "document.getElementById('cbo_floor').value = '".$r_batch[csf("floor_id")]."';\n";
			echo "load_drop_down( 'requires/subcon_dyeing_production_controller', document.getElementById('cbo_company_id').value+'**'+".$r_batch[csf("floor_id")].", 'load_drop_machine', 'machine_td' );\n";
			echo "document.getElementById('cbo_machine_name').value = '".$r_batch[csf("machine_id")]."';\n";
			echo "$('#cbo_machine_name').attr('disabled',true);\n";
			echo "$('#cbo_floor').attr('disabled',true);\n";
		
			if($r_batch[csf("load_unload_id")]==2)
			{
				echo "document.getElementById('txt_update_id').value 		= '".$r_batch[csf("id")]."';\n";
				echo "document.getElementById('txt_process_end_date').value = '".($r_batch[csf("load_unload_id")] == 1 ? "" : change_date_format($r_batch[csf("process_end_date")]))."';\n";
				echo "document.getElementById('txt_process_date').value = '".($r_batch[csf("load_unload_id")] == 1 ? "" : change_date_format($r_batch[csf("production_date")]))."';\n";
				echo "document.getElementById('txt_water_flow').value	= '".($r_batch[csf("load_unload_id")] == 1 ? "" : $r_batch[csf("water_flow_meter")])."';\n";
				echo "document.getElementById('cbo_ltb_btb').value		= '".$r_batch[csf("ltb_btb_id")]."';\n";

				echo "document.getElementById('txt_end_minutes').value	= '".$r_batch[csf("end_minutes")]."';\n";
				echo "document.getElementById('txt_end_hours').value	= '".$r_batch[csf("end_hours")]."';\n";
				
				echo "document.getElementById('cbo_result_name').value	= '".$r_batch[csf("result")]."';\n";
				echo "document.getElementById('txt_remarks').value	= '".($r_batch[csf("load_unload_id")] == 1 ? "" : $r_batch[csf("remarks")])."';\n";
				
				echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_pro_fab_subprocess',1);\n"; 	
			}
			else
			{
				echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_pro_fab_subprocess',0);\n";	
			}
		}
	}
	exit();	
}

if($action=='show_fabric_desc_listview')
{
	if($db_type==0) $select_group=" group by item_description"; 
	else if($db_type==2) $select_group="group by po_id, prod_id, item_description, width_dia_type";//order by id desc limit 0,1
	else $select_group="";
	$process_id_arr=return_library_array( "select id,main_process_id from  subcon_ord_dtls",'id','main_process_id');

	$result=sql_select("select po_id, prod_id, item_description, width_dia_type, sum(batch_qnty) as batch_qnty from pro_batch_create_dtls where mst_id='$data' and status_active=1 and is_deleted=0 $select_group");
	$i=1;
	$b_qty=0;
	foreach($result as $row)
	{
		if($process_id_arr[$row[csf('po_id')]]==2)
		{
			$garments_item=return_library_array( "select id,const_comp from lib_subcon_charge",'id','const_comp');	
		}
		else if($process_id_arr[$row[csf('po_id')]]==1 || $process_id_arr[$row[csf('po_id')]]==5 ||$process_id_arr[$row[csf('po_id')]]==8 || $process_id_arr[$row[csf('po_id')]]==9)
		{
			$garments_item;
		}
		else
		{
			$garments_item=return_library_array( "select id,const_comp from lib_subcon_charge",'id','const_comp');		
		}
		
		$desc=explode(",",$row[csf('item_description')]);
	?>
    	<tr class="general" id="row_<? echo $i; ?>">
            <td><input type="text" name="txt_cons_comp_<? echo $i; ?>" id="txt_cons_comp_<? echo $i; ?>" class="text_boxes" style="width:170px;" value="<? echo $desc[0]; ?>" disabled/></td>
            <td><input type="text" name="txt_gsm_<? echo $i; ?>" id="txt_gsm_<? echo $i; ?>" class="text_boxes" style="width:60px;" value="<? echo $desc[1]; ?>" disabled/></td>
            <td><input type="text" name="txt_body_part_<? echo $i; ?>" id="txt_body_part_<? echo $i; ?>" class="text_boxes" style="width:110px;" value="<? echo	$desc[2];  //$row[csf('width_dia_type')] ?>" disabled/></td>
            <td><input type="text" name="txt_dia_width_<? echo $i; ?>" id="txt_dia_width_<? echo $i; ?>" class="text_boxes" style="width:70px;" value="<? echo  $fabric_typee[$row[csf('width_dia_type')]]; ?>" disabled/></td>
            <td><input type="text" name="txt_batch_qnty_<? echo $i; ?>" id="txt_batch_qnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px;" value="<? echo $row[csf('batch_qnty')]; ?>" disabled/></td>
        </tr>
		<?
        $b_qty+= $row[csf('batch_qnty')];
		$i++;
	 }
	?>
	 <tr>
        <td colspan="4" align="right"><b>Sum:</b> <? //echo $b_qty; ?> </td>
         <td><input type="text" name="txt_total_batch_qty" id="txt_total_batch_qty" value="<? echo $b_qty; ?>" class="text_boxes_numeric" style="width:80px;" readonly /> </td>
    </tr>
	<?
	exit();
}

if($action=="save_update_delete")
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
		$field_array="";
		$data_array="";
		$id=return_next_id( "id", "pro_fab_subprocess", 1 ) ;
		//echo $cbo_load_unload;die;
		if($cbo_load_unload=="'1'")
		{
			$field_array="id, company_id, batch_no, batch_id, batch_ext_no, process_id, ltb_btb_id, water_flow_meter, process_end_date, end_hours, end_minutes, machine_id, floor_id, load_unload_id, entry_form, remarks, inserted_by, insert_date";			
			$data_array="(".$id.",".$cbo_company_id.",".$txt_batch_no.",".$hidden_batch_id.",".$txt_ext_id.",".$cbo_sub_process.",".$cbo_ltb_btb.",".$txt_water_flow.",".$txt_process_start_date.",".$txt_start_hours.",".$txt_start_minutes.",".$cbo_machine_name.",".$cbo_floor.",".$cbo_load_unload.",38,".$txt_remarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		if($cbo_load_unload=="'2'")
		{
			$field_array="id, company_id, batch_no, batch_id, batch_ext_no, process_id, ltb_btb_id, water_flow_meter, process_end_date, production_date, end_hours, end_minutes, machine_id, floor_id, load_unload_id, result, entry_form, remarks, inserted_by, insert_date";			
			$data_array="(".$id.",".$cbo_company_id.",".$txt_batch_no.",".$hidden_batch_id.",".$txt_ext_id.",".$cbo_sub_process.",".$cbo_ltb_btb.",".$txt_water_flow.",".$txt_process_end_date.",".$txt_process_date.",".$txt_end_hours.",".$txt_end_minutes.",".$cbo_machine_name.",".$cbo_floor.",".$cbo_load_unload.",".$cbo_result_name.",38,".$txt_remarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		//print_r($data_array);
		}
		//echo "insert into pro_fab_subprocess (".$field_array.") values ".$data_array;die;
		$rID=sql_insert("pro_fab_subprocess",$field_array,$data_array,0);
		check_table_status( $_SESSION['menu_id'],0);	
		if($db_type==0)
		{
			if($rID)
			{
				mysql_query("COMMIT");  
				echo "0**".$id;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".$id;
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if($rID)
			{
				oci_commit($con);
				echo "0**".$id;
			}
			else
			{
				oci_rollback($con);
				echo "10**".$id;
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
		$update_id=str_replace("'","",$txt_update_id);
		
		$field_array="";
		$data_array="";
		$id=return_next_id( "id", "pro_fab_subprocess", 1 ) ;
		//echo $cbo_load_unload;die;
		if($cbo_load_unload=="'1'")
		{
			$field_array_update="company_id*batch_no*batch_id*batch_ext_no*process_id*ltb_btb_id*water_flow_meter*process_end_date*end_hours*end_minutes*machine_id*floor_id*load_unload_id*entry_form*remarks*updated_by*update_date";
			$data_array_update="".$cbo_company_id."*".$txt_batch_no."*".$hidden_batch_id."*".$txt_ext_id."*".$cbo_sub_process."*".$cbo_ltb_btb."*".$txt_water_flow."*".$txt_process_start_date."*".$txt_start_hours."*".$txt_start_minutes."*".$cbo_machine_name."*".$cbo_floor."*".$cbo_load_unload."*38*".$txt_remarks."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		}
		if($cbo_load_unload=="'2'")
		{
			$field_array_update="company_id*batch_no*batch_id*batch_ext_no*process_id*ltb_btb_id*water_flow_meter*process_end_date*production_date*end_hours*end_minutes*machine_id*floor_id*load_unload_id*result*entry_form*remarks*updated_by*update_date";
			$data_array_update="".$cbo_company_id."*".$txt_batch_no."*".$hidden_batch_id."*".$txt_ext_id."*".$cbo_sub_process."*".$cbo_ltb_btb."*".$txt_water_flow."*".$txt_process_end_date."*".$txt_process_date."*".$txt_end_hours."*".$txt_end_minutes."*".$cbo_machine_name."*".$cbo_floor."*".$cbo_load_unload."*".$cbo_result_name."*38*".$txt_remarks."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		}
		$rID=sql_update("pro_fab_subprocess",$field_array_update,$data_array_update,"id",$update_id,0);
		//echo "insert into pro_fab_subprocess values $field_array_update,$field_array_update,'id',$update_id,0)";die;
		check_table_status( $_SESSION['menu_id'],0);	
		if($db_type==0)
		{
			if($rID)
			{
				mysql_query("COMMIT");  
				echo "1**".$update_id;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".$update_id;
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			oci_commit($con);
			echo "1**".$update_id;
		}
		else
		{
			oci_rollback($con);
			echo "10**".$update_id;
		}
		disconnect($con);
		die;
	}
}

if($action=="check_batch_no")
{
	$data=explode("**",$data);
	//echo "select id, batch_no from pro_batch_create_mst where batch_no='".trim($data[1])."' and company_id='".trim($data[0])."' and is_deleted=0 and status_active=1 order by id desc";
	$sql="select id, batch_no from pro_batch_create_mst where batch_no='".trim($data[1])."' and company_id='".trim($data[0])."' and is_deleted=0 and status_active=1 order by id desc";
	$data_array=sql_select($sql,1);
	if(count($data_array)>0)
	{
		echo "1"."_".$data_array[0][csf('id')];
	}
	else
	{
		echo "0_";
	}
	exit();
}

if($action=="check_batch_no_load")
{
	$data=explode("**",$data);
	$sql="select id, batch_id from pro_fab_subprocess where  company_id='".trim($data[0])."' and  batch_id='".trim($data[2])."' and load_unload_id=1 and is_deleted=0 and status_active=1";
	
	$data_array=sql_select($sql);
	if(count($data_array)>0)
	{
		echo "1"."_".$data_array[0][csf('batch_id')];
	}
	else
	{
		echo "0_";
	}
	exit();	
}

if ($action=="on_change_data")
{	
	extract($_REQUEST);
	$explode_data = explode("_",$data);
	$type = $explode_data[0];
	$company_id = $explode_data[1];
	if($data=="1") // Loading
	{
		?>
		<div>
		<fieldset>
            <table cellpadding="0" cellspacing="2" width="100%" id="main_tbl">
                <tr>
                    <td class="must_entry_caption" width="130">Company</td>
                    <td>
						<?
                        echo create_drop_down( "cbo_company_id", 135, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "--Select Company--", $selected, "load_drop_down('requires/subcon_dyeing_production_controller', this.value, 'load_drop_floor', 'floor_td' );","","","","","" );
                        ?>
                        <input type="hidden" name="txt_update_id" id="txt_update_id" style="width:100px;" class="text_boxes"  readonly />
                    </td>
                </tr>
                <tr> 
                    <td width="" class="must_entry_caption">Batch No.</td>
                    <td>
                        <input type="text" name="txt_batch_no" id="txt_batch_no" class="text_boxes" style="width:122px;" placeholder="Write/Browse" maxlength="20" title="Maximum 20 Character" onDblClick="openmypage_batchnum();" onChange="check_batch();"  />
                        <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" class="text_boxes" readonly />
                    </td>
                </tr>
                <tr>
                    <td class="">Process </td>
                    <td>
						<?
							echo create_drop_down( "cbo_sub_process", 135, $conversion_cost_head_array,"", 0, "", 0, "","","34,60,61,62,82,83,84,85,86,87,89,100","","","");
                        ?>
                    </td>
                </tr>
                <tr>
                    <td class="">LTB/BTB </td>
                    <td>
						<? $ltb_btb=array(1=>'BTB',2=>'LTB');
							echo create_drop_down( "cbo_ltb_btb", 135, $ltb_btb,"", 1, "-- Select --", 1, "","","","","","");
                        ?>
                    </td>
                </tr>
                <tr>
                    <td class="">Water Flow Reading </td>
                    <td>
                        <input type="text" name="txt_water_flow" id="txt_water_flow" style="width:122px;" class="text_boxes"   />
                    </td>
                </tr>
                <tr>
                    <td class="must_entry_caption">Process St. Date</td>
                    <td>
                        <input type="text" name="txt_process_start_date" id="txt_process_start_date" class="datepicker" style="width:122px;"  readonly/>
                    </td>
                </tr>
                <tr>
                    <td class="must_entry_caption">Process St. Time</td>
                    <td>
                        <input type="text" name="txt_start_hours" id="txt_start_hours" class="text_boxes_numeric" placeholder="Hours" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_start_hours','txt_end_date',2,23)" value="<? echo date('H');?>"  />
                        <input type="text" name="txt_start_minutes" id="txt_start_minutes" class="text_boxes_numeric" placeholder="Minutes" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_start_minutes','txt_end_date',2,59)" value="<? echo date('i');?>"  />
                    </td>
                </tr>
                <tr>
                    <td class="must_entry_caption">Floor</td>
                    <td id="floor_td">
						<?
							echo create_drop_down( "cbo_floor", 135, "select id,floor_name from lib_prod_floor where status_active =1 and is_deleted=0 order by floor_name","id,floor_name", 1, "-- Select Floor --", $selected, "",0,"","","","",4 );
                        ?>
                    </td>
                <tr>
                <tr>
                    <td class="must_entry_caption">Machine Name</td>
                    <td id="machine_td">
						<?
							echo create_drop_down("cbo_machine_name", 135, $blank_array,"", 1, "-- Select Machine --", 0, "",0,"","","",""); 
                        ?>
                    </td>
                </tr>
                 <tr>
                    <td style="display:none">Multi Batch Loading</td>
                    <td  style="display:none">
                        <?
                            //echo create_drop_down("cbo_yesno", 80, $yes_no,"", 1, "-- Select--", 2, "",0,"","","",""); 
                        ?>
                    </td>
                </tr>
            </table>
			</fieldset>
        </div>
		<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
		<?    				
	}
	else if($data=="2") // Un-loading
	{
		?>
		<fieldset>
		<table cellpadding="0" cellspacing="2" width="100%" id="main_tbl">
            <tr>
                <td class="must_entry_caption" width="130">Company</td>
                <td>
					<?
						echo create_drop_down( "cbo_company_id", 135, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "--Select Company--", $selected, "load_drop_down('requires/subcon_dyeing_production_controller', this.value, 'load_drop_floor', 'floor_td' );" );
                    ?>
                    <input type="hidden" name="txt_update_id" id="txt_update_id" style="width:100px;" class="text_boxes" readonly />
                </td>
            </tr>
            <tr> 
                <td width="" class="must_entry_caption">Batch No.</td>
                <td>
                    <input type="text" name="txt_batch_no" id="txt_batch_no" class="text_boxes" style="width:122px;" placeholder="Write/Browse" maxlength="20" title="Maximum 20 Character" onDblClick="openmypage_batchnum();" onChange="check_batch();" />
                    <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" class="text_boxes" readonly />
                    <!--<input type="hidden" name="txt_ext_id" id="txt_ext_id" style="width:100px;" class="text_boxes" readonly />-->
                </td>
            </tr>
            <tr>
                <td class="">Process </td>
                <td>
					<?
						echo create_drop_down( "cbo_sub_process", 135, $conversion_cost_head_array,"", 0, "", 0, "","","32,63,83,84" );
                    ?>
                </td>
            </tr>
            <tr>
                <td class="">LTB/BTB </td>
                <td>
					<? $ltb_btb=array(1=>'BTB',2=>'LTB');
						echo create_drop_down( "cbo_ltb_btb", 135, $ltb_btb,"", 1, "-- Select --", 0, "","","","","","");
                    ?>
                </td>
            </tr>
            <tr>
                <td class="">Water Flow Reading </td>
                <td>
                    <input type="text" name="txt_water_flow" id="txt_water_flow" style="width:122px;" class="text_boxes"  />
                </td>
            </tr>
             <tr>
                <td class="must_entry_caption">Production Date</td>
                <td>
                    <input type="text" name="txt_process_end_date" id="txt_process_end_date" class="datepicker" style="width:122px;" readonly/>
                </td>
            </tr>
            <tr>
                <td class="must_entry_caption">Process End Date</td>
                <td>
                    <input type="text" name="txt_process_date" id="txt_process_date" class="datepicker" style="width:122px;" readonly/>
                </td>
            </tr>
            <tr>
                <td class="must_entry_caption">Process End Time</td>
                <td>
                    <input type="text" name="txt_end_hours" id="txt_end_hours" class="text_boxes_numeric" placeholder="Hours" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_end_hours','txt_end_date',2,23)" value="<? echo date('H');?>" />
                    <input type="text" name="txt_end_minutes" id="txt_end_minutes" class="text_boxes_numeric" placeholder="Minutes" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_end_minutes','txt_end_date',2,59)" value="<? echo date('i');?>" />
                </td>
            </tr>
                <td class="must_entry_caption">Floor</td>
                <td id="floor_td">
					<?
						echo create_drop_down( "cbo_floor", 135, "select id,floor_name from lib_prod_floor where status_active =1 and is_deleted=0 order by floor_name limit 0 ,0","id,floor_name", 1, "-- Select Floor --", $selected, "",0,"","","","",4 );
                    ?>
                </td>
            <tr>
                <td class="must_entry_caption">Machine Name</td>
                <td id="machine_td">
					<?
						echo create_drop_down("cbo_machine_name", 135, $blank_array,"", 1, "-- Select Machine --", 0, "",1 ); 
                    ?>
                </td>
            </tr>
            <tr>
                <td>Result</td>
                <td>
					<?
						echo create_drop_down("cbo_result_name", 135, $dyeing_result,"", 1, "-- Select Result --", 0, "",0 ,"","","","","txt_remarks"); 
                    ?>
                </td>
            </tr>
            <tr>
                <td>Shift Name</td>
                <td>
                    <?
                        echo create_drop_down("cbo_shift_name", 135, $shift_name,"", 1, "-- Select Shift --", 0, "",0 ,"","","","",""); 
                    ?>
                </td>
            </tr>
		</table>
		<input type="hidden" name="txt_process_start_date" id="txt_process_start_date" />
		<input type="hidden" name="txt_start_minutes" id="txt_start_minutes" class="text_boxes_numeric"  />
		<input type="hidden" name="cbo_ltb_btb" id="cbo_ltb_btb" class="text_boxes_numeric"  />
		</fieldset>
		<?    				
	} 
	?>
	<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
    <?
	exit();
}
?>