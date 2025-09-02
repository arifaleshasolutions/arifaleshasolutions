<? 
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


$mrr_date_check="";
$select_insert_year="";
$date_ref="";
$group_concat="";
if($db_type==2 || $db_type==1)
{
	$mrr_date_check="and to_char(insert_date,'YYYY')=".date('Y',time())."";
	$select_insert_year="to_char";
	$date_ref=",'YYYY'";
	$group_concat="wm_concat";
	// LISTAGG(b.po_breakdown_id, ',') WITHIN GROUP (ORDER BY po_breakdown_id) 
}
else if ($db_type==0)
{
	$mrr_date_check="and year(insert_date)=".date('Y',time())."";
	$select_insert_year="year";
	$date_ref="";
	$group_concat="group_concat";
}



//------------------------------------------------------------------------------------------------------
if ($action=="load_buyer_details")
{
	echo create_drop_down( "txt_search_common", 230, "select a.id, a.buyer_name from lib_buyer a,  lib_buyer_tag_company b where a.id=b.buyer_id and b.tag_company=$data order by  a.buyer_name","id,buyer_name", 1, "-- Select --", 0, "",0 );
	exit();  	 
}

if ($action=="load_drop_down_supplier")
{
	echo create_drop_down( "cbo_supplier", 170, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b, lib_supplier_tag_company c where a.id=b.supplier_id and a.id=c.supplier_id and b.party_type in(2) and c.tag_company in($data) and a.status_active=1 and a.is_deleted=0 order by a.supplier_name ","id,supplier_name", 1, "-- Select --", 0, "",0 );
	exit();  	 
}

if ($action=="load_details_container") //Yarn
{  
   	if($data==2) // independent
	{
		$i=1;
 	?>
	<div style="width:1150px;">
        <table cellspacing="0" width="100%" class="rpt_table" id="tbl_details" border="1" rules="all">
            <thead>
                <tr>
                    <th class="must_entry_caption">Color</th>
                    <th class="must_entry_caption">Count</th>
                    <th>Composition</th>
                    <th>%</th>
                    <th style="display:none">Comp 2</th>
                    <th style="display:none">%</th>
                    <th class="must_entry_caption">Yarn Type</th>
                    <th class="must_entry_caption">UOM</th>
                    <th class="must_entry_caption">Quantity</th>
                    <th class="must_entry_caption">Rate</th>
                    <th class="must_entry_caption">Value</th>
                    <th>In-house Date</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>    
            </thead>
            <tbody>
                <tr class="general" id="<? echo $i;?>">
                	<input type="hidden" name="txt_row_id_<? echo $i;?>" id="txt_row_id_<? echo $i;?>" value="<? echo $row[csf("id")]; ?>" />
                    <td width="130">
                        <input type="hidden" name="txt_po_<? echo $i;?>" id="txt_po_<? echo $i;?>" class="text_boxes" style="width:130px" value="" disabled readonly />
                        <input type="hidden" name="txt_po_brakdown_id_<? echo $i;?>" id="txt_po_brakdown_id_<? echo $i;?>" value="" disabled readonly />
                        
                        <input type="text" name="txt_color_<? echo $i;?>" id="txt_color_<? echo $i;?>" class="text_boxes" onKeyPress="colorName(<? echo $i;?>)" onKeyUp="fn_copy_color(<? echo $i;?>)" style="width:80px"/>
                        <input type="hidden" id="hidden_colorID_<? echo $i;?>" value=""  />
                    </td>
                    <td width="100">
                        <?
                            echo create_drop_down( "cbocount_".$i, 100, "select id,yarn_count from lib_yarn_count where is_deleted = 0 AND status_active = 1 ORDER BY yarn_count ASC","id,yarn_count", 1, "Select", 0, "",0 );
                        ?>
                    </td>
                    <td width="200">
                        <?  echo create_drop_down( "cbocompone_".$i, 200, $composition,"", 1, "-- Select --", 0, "",0,"" ); ?></td>
                    <td width="50"><input type="text" id="percentone_<? echo $i; ?>"  name="percentone_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_one')" value="" /></td>
                    <td width="100" style="display:none"><?  echo create_drop_down( "cbocomptwo_".$i, 100, $composition,"", 1, "-- Select --", 0, "control_composition($i,this.id,'percent_two')",0,"" ); ?></td>
                    <td width="50" style="display:none"><input type="text" id="percenttwo_<? echo $i; ?>"  name="percenttwo_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_two')" value=""  /></td>
                    <td width="100">
                        <?
                            echo create_drop_down( "cbotype_".$i, 100, $yarn_type,"", 1, "Select", 0, "",0 );
                        ?> 
                    </td> 
                    <td width="50">
                        <?
                            echo create_drop_down( "cbo_uom_".$i, 70, $unit_of_measurement,"", 1, "Select", 12, "",1 );
                        ?>      
                    </td>
                    <td width="50">
                        <input type="text" name="txt_quantity_<? echo $i;?>" id="txt_quantity_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric" style="width:50px;"/>
                    </td>
                    <td width="50">
                        <input type="text" name="txt_rate_<? echo $i;?>" id="txt_rate_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric"  style="width:50px;" />
                    </td>
                    <td width="80">
                        <input type="text" name="txt_amount_<? echo $i;?>" id="txt_amount_<? echo $i;?>" class="text_boxes_numeric" style="width:80px;" readonly />
                    </td>
                    <td width="80">
                        <input type="text" name="txt_inhouse_date_<? echo $i;?>" id="txt_inhouse_date_<? echo $i;?>" class="datepicker" style="width:70px;" readonly />
                    </td>
                    <td width="80">
                        <input type="text" name="txt_remarks_<? echo $i;?>" id="txt_remarks_<? echo $i;?>" class="text_boxes" style="width:80px;" />
                    </td>
                    <td width="80">
                         <input type="button" id="increaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'increase');" />
                         <input type="button" id="decreaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'decrease');" />
                    </td> 
                </tr>
            </tbody>
        </table>
        <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
	</div>	
	<?
		exit();
	}
	else //blank container 
	{
		echo "";
		exit();
	}
}

if ($action=="append_load_details_container")//Yarn details append table row
{   
	$i=$data;
	?>
    <tr class="general" id="<? echo $i;?>">
        <td width="80">
            <input type="hidden" name="txt_po_<? echo $i;?>" id="txt_po_<? echo $i;?>" class="text_boxes" style="width:80px" value="" disabled readonly />
            <input type="hidden" name="txt_po_brakdown_id_<? echo $i;?>" id="txt_po_brakdown_id_<? echo $i;?>" value="" disabled readonly />
            <input type="hidden" name="txt_row_id_<? echo $i;?>" id="txt_row_id_<? echo $i;?>" value="<? echo $row[csf("id")]; ?>" />
            
            <input type="text" name="txt_color_<? echo $i;?>" id="txt_color_<? echo $i;?>" class="text_boxes" onKeyPress="colorName(<? echo $i;?>)" onKeyUp="fn_copy_color(<? echo $i;?>)" style="width:80px"/>
            <input type="hidden" id="hidden_colorID_<? echo $i;?>" value=""  />
        </td>
        <td width="100">
            <?
                echo create_drop_down( "cbocount_".$i, 100, "select id,yarn_count from lib_yarn_count where is_deleted = 0 AND status_active = 1 ORDER BY yarn_count ASC","id,yarn_count", 1, "Select", 0, "",0 );
            ?>
        </td>
        <td width="200">
            <?  echo create_drop_down( "cbocompone_".$i, 200, $composition,"", 1, "-- Select --", $row[csf("copm_one_id")], "",$disabled,"" ); ?></td>
        <td width="50"><input type="text" id="percentone_<? echo $i; ?>"  name="percentone_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_one')" value="<? echo $row[csf("percent_one")];  ?>" <? if($disabled==0){echo "";}else{echo "disabled";}?>  /></td>
        <td width="100" style="display:none"><?  echo create_drop_down( "cbocomptwo_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("copm_two_id")], "control_composition($i,this.id,'percent_two')",$disabled,"" ); ?></td>
        <td width="50" style="display:none"><input type="text" id="percenttwo_<? echo $i; ?>"  name="percenttwo_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_two')" value="<? echo $row[csf("percent_two")];  ?>" <? if($disabled==0){echo "";}else{echo "disabled";}?>  /></td>
        <td width="80">
            <?
                echo create_drop_down( "cbotype_".$i, 80, $yarn_type,"", 1, "Select", 0, "",0 );
            ?> 
        </td> 
        <td width="50">
            <?
                echo create_drop_down( "cbo_uom_".$i, 70, $unit_of_measurement,"", 1, "Select", 12, "",1 );
            ?>      
        </td>
        <td width="50">
            <input type="text" name="txt_quantity_<? echo $i;?>" id="txt_quantity_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric" style="width:50px;"/>
        </td>
        <td width="50">
            <input type="text" name="txt_rate_<? echo $i;?>" id="txt_rate_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric"  style="width:50px;" />
        </td>
        <td width="80">
            <input type="text" name="txt_amount_<? echo $i;?>" id="txt_amount_<? echo $i;?>" class="text_boxes_numeric" style="width:80px;" readonly />
        </td>
        <td width="80">
            <input type="text" name="txt_inhouse_date_<? echo $i;?>" id="txt_inhouse_date_<? echo $i;?>" class="datepicker" style="width:70px;" readonly />
        </td>
        <td width="80">
            <input type="text" name="txt_remarks_<? echo $i;?>" id="txt_remarks_<? echo $i;?>" class="text_boxes" style="width:80px;" />
        </td>
        <td width="80">
             <input type="button" id="increaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'increase');" />
             <input type="button" id="decreaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'decrease');" />
        </td> 
    </tr>
	<?
	exit();
}

// buyer order popoup here
if($action=="order_popup")
{
	extract($_REQUEST); 
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	$cbo_wo_basis=str_replace("'","",$cbo_wo_basis);
	
	?>
	<script>
		$(document).ready(function(e) {
            $("#txt_search_common").focus();
        });
		function search_populate(str)
		{
			//alert(str);
			str=str.split('_');
			if(str[0]==0) 
			{		
				document.getElementById('search_by_th_up').innerHTML="Order No";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';		 
			}
			else if(str[0]==1) 
			{
				document.getElementById('search_by_th_up').innerHTML="Style Ref. Number";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';
			}
			else //if(str==2)
			{
				load_drop_down( 'yarn_work_order_controller', str[1], 'load_buyer_details', 'search_by_td' );
				document.getElementById('search_by_th_up').innerHTML="Select Buyer Name";
			}																																													
		}
		
	var selected_id = new Array;
	var selected_name = new Array;
	var selected_job = new Array;
	
	function check_all_data()
	{
		var tbl_row_count = document.getElementById( 'table_body' ).rows.length;
		tbl_row_count = tbl_row_count - 1;
		//alert(tbl_row_count);return;
		for( var i = 1; i <= tbl_row_count; i++ ) {
			js_set_value( i );
		}
	}
	
	function toggle( x, origColor ){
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
				js_set_value( old[i] ) 
			}
		}
	}
	
	function js_set_value( str ) 
	{
			toggle( document.getElementById( 'search' + str ), '#FFFFCC' );
			
			if( jQuery.inArray( $('#txt_individual_id' + str).val(), selected_id ) == -1 ) {
				selected_id.push( $('#txt_individual_id' + str).val() );
				selected_name.push( $('#txt_individual' + str).val() );
				selected_job.push( $('#txt_individual_job' + str).val() );
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
 					if( selected_id[i] == $('#txt_individual_id' + str).val() ) break;
				}
				selected_id.splice( i, 1 );
				selected_name.splice( i, 1 );
				selected_job.splice( i, 1 );
			}
			var id =''; var name =''; var job = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				name += selected_name[i] + ',';
				job += ""+selected_job[i] + ",";
			}
			id 		= id.substr( 0, id.length - 1 );
			name 	= name.substr( 0, name.length - 1 );
			job 	= job.substr( 0, job.length - 1 );
			
			$('#txt_selected_id').val( id );
			$('#txt_selected').val( name );
			$('#txt_selected_job').val( job );
	}
	
	function reset_hidden()
	{
		if($("#txt_selected").val()=="")
		{
			$("#txt_selected").val('');
			$("#txt_selected_id").val('');
			$("#txt_selected_job").val(''); 			
 		}
		else
		{
			var selectID = $('#txt_selected_id').val().split(",");
			var selectName = $('#txt_selected').val().split(",");
			var selectJob = $('#txt_selected_job').val().split(",");
			for(var i=0;i<selectID.length;i++)
			{
				selected_id.push( selectID[i] );
				selected_name.push( selectName[i] );
				selected_job.push( selectJob[i] );
			}
		}
	}
    </script>
</head>
<body>
<div align="center" style="width:100%;" >
<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="800" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all" align="center">
            <thead>
                <th width="130">Search By</th>
                <th width="180" align="center" id="search_by_th_up">Enter Order Number</th>
                <th width="200">Date Range</th>
                <th width="80"><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>
            </thead>
            <tr class="general">
                <td width="130">  
                    <? 
                        $searchby_arr=array(0=>"Order No",1=>"Style Ref. Number",2=>"Buyer Name");
                        echo create_drop_down( "txt_search_by", 130, $searchby_arr,"", 1, "-- Select Sample --", $selected, "search_populate(this.value+'_'+$company)",0 );
                    ?>
                </td>
                <td width="180" align="center" id="search_by_td">				
                    <input type="text" style="width:230px" class="text_boxes"  name="txt_search_common" id="txt_search_common" onKeyDown="if (event.keyCode == 13) document.getElementById('btn_show').click()" />			
                </td>
                <td align="center">
                    <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"> To
                    <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
                </td> 
                <td align="center">
                    <input type="button" name="btn_show" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_by').value+'_'+document.getElementById('txt_search_common').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>+'_'+'<? echo $garments_nature; ?>'+'_'+'<? echo $txt_buyer_po; ?>', 'create_po_search_list_view', 'search_div', 'yarn_work_order_controller', 'setFilterGrid(\'table_body\',-1)');reset_hidden();set_all();" style="width:100px;" />
                </td>
            </tr>
            <tr>
                <td colspan="4" align="center" height="40" valign="middle">
                    <? echo load_month_buttons(1);  ?>
                </td>
            </tr>
        </table>
        <div style="margin-top:5px" id="search_div"></div>    
        <table width="800" cellspacing="0" cellpadding="0" style="border:none" align="center">
            <tr>
                <td align="center" height="30" valign="bottom">
                    <div style="width:100%"> 
                        <div style="width:50%; float:left" align="left">
                            <input type="checkbox" name="check_all" id="check_all" onClick="check_all_data()" /> Check / Uncheck All
                        </div>
                        <div style="width:50%; float:left" align="left">
                            <input type="hidden" id="txt_selected_id" value="<? //echo $txt_buyer_po; ?>"  /> <!--po break down id here -->
                            <input type="hidden" id="txt_selected" value="<? //echo $txt_buyer_po_no; ?>"  /> <!--po number here -->
                            <input type="hidden" id="txt_selected_job" value="<? //echo $txt_job_selected; ?>"  /> <!--job number here -->
                            <input type="button" name="close" onClick="parent.emailwindow.hide();" class="formbutton" value="Close" style="width:100px" />
                        </div>
                    </div>
                </td>
            </tr>
        </table> 
    </form>
    </div>
    </body>           
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </html>
    <?
	exit();
}


if($action=="create_po_search_list_view")
{
 	extract($_REQUEST); 
	$ex_data = explode("_",$data);
	$txt_search_by = $ex_data[0];
	$txt_search_common = $ex_data[1];
	$txt_date_from = $ex_data[2];
	$txt_date_to = $ex_data[3];
	$company = $ex_data[4];
 	$garments_nature = $ex_data[5];
	$txt_buyer_po = $ex_data[6];
	//and a.garments_nature=$garments_nature
	//print $company; $txt_pay_date=date("j-M-Y",strtotime($txt_pay_date));		
	$sql_cond="";
	if(trim($txt_search_common)!="")
	{
		if(trim($txt_search_by)==0)
			$sql_cond = " and b.po_number like '%".trim($txt_search_common)."%'";
		else if(trim($txt_search_by)==1)
			$sql_cond = " and a.style_ref_no like '%".trim($txt_search_common)."%'";
		else if(trim($txt_search_by)==2)
			$sql_cond = " and a.buyer_name=trim('$txt_search_common')";		
 	}
	if($txt_date_from!="" || $txt_date_to!="") $sql_cond .= " and b.shipment_date between '".date("j-M-Y",strtotime($txt_date_from))."' and '".date("j-M-Y",strtotime($txt_date_to))."'";
	if(trim($company)!="") $sql_cond .= " and a.company_name='$company'";
	if(trim($txt_buyer_po)!="") $buyer_po_arr = explode(",",$txt_buyer_po);
	
 	$sql = "select b.id, a.order_uom, a.buyer_name, a.company_name, a.total_set_qnty, a.set_break_down, a.job_no_prefix_num, a.job_no, a.style_ref_no, $select_insert_year(a.insert_date $date_ref) as year, b.shipment_date, b.po_number, b.po_quantity
			from wo_po_details_master a, wo_po_break_down b 
			where a.job_no = b.job_no_mst and a.status_active=1 and  a.is_deleted=0 $sql_cond"; //and a.garments_nature=$garments_nature
	//echo $sql;
	$result = sql_select($sql);
 	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	?>
    <div style="width:920px;">
     	<table cellspacing="0" width="100%" class="rpt_table" border="1" rules="all">
            <thead>
                <th width="50">SL</th>
                <th width="70">Job No</th>
                <th width="80">Job Year</th>
                <th width="150">Order No</th>
                <th width="130">Buyer</th>
                <th width="150">Style</th>
                <th width="120">Order Qnty</th>
                <th>Shipment Date</th>
             </thead>
     	</table>
     </div>
     <div style="width:920px; max-height:230px;overflow-y:scroll;" >	 
        <table cellspacing="0" width="902" class="rpt_table" id="table_body" border="1" rules="all">
			<?
			$i=1; $po_row_id='';
            foreach( $result as $row )
            {
                if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				if( in_array($row[csf('id')],$buyer_po_arr)) 
				{
					if($pi_row_id=="") $po_row_id=$i; else $po_row_id.=",".$i;
				}
 				?>
                <tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i; ?>" style="text-decoration:none;cursor:pointer;" onClick="js_set_value(<? echo $i;?>)"> 
                    <td width="50" align="center">
                        <? echo $i; ?>
                        <input type="hidden" name="txt_individual_id" id="txt_individual_id<? echo $i ?>" value="<? echo $row[csf('id')]; ?>"/>
                        <input type="hidden" name="txt_individual" id="txt_individual<? echo $i ?>" value="<? echo $row[csf('po_number')]; ?>"/>
                        <input type="hidden" name="txt_individual_job" id="txt_individual_job<? echo $i ?>" value="<? echo $row[csf('job_no')]; ?>"/>
                    </td>
                    <td width="70" align="center"><? echo $row[csf("job_no_prefix_num")]; ?></td>
                    <td width="80" align="center"><? echo $row[csf("year")]; ?></td>
                    <td width="150" align="center"><? echo $row[csf("po_number")]; ?></td>
                    <td width="130"><? echo $buyer_arr[$row[csf("buyer_name")]];  ?></td>	
                    <td width="150"><p><? echo $row[csf("style_ref_no")]; ?></p></td>
                    <td width="120" align="right"><? echo $row[csf("po_quantity")];?> </td>
                    <td align="center"><? echo change_date_format($row[csf("shipment_date")]);?></td>
                </tr>
				<? 
				$i++;
             }
   			?>
            <input type="hidden" name="txt_po_row_id" id="txt_po_row_id" value="<? echo $po_row_id; ?>"/>
		</table> 
	</div>     
	<?	
	exit();	
}

if($action=="requisition_popup")
{
	extract($_REQUEST); 
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	$cbo_wo_basis=str_replace("'","",$cbo_wo_basis);
	
	?>
	<script>
	var selected_dtls_id = new Array;
	var selected_id = new Array;
	var selected_reqsition = new Array;
	
	function check_all_data()
	{
		var tbl_row_count = document.getElementById( 'table_body' ).rows.length;
		tbl_row_count = tbl_row_count - 1;
		//alert(tbl_row_count);return;
		for( var i = 1; i <= tbl_row_count; i++ ) {
			js_set_value( i );
		}
	}
	
	function toggle( x, origColor ){
		var newColor = 'yellow';
		if ( x.style ) { 
			x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
		}
	}
	
	function set_all()
	{
		var old=document.getElementById('txt_req_row_id').value;
		if(old!="")
		{   
			old=old.split(",");
			for(var i=0; i<old.length; i++)
			{  
				js_set_value( old[i] ) 
			}
		}
	}
	
	function js_set_value( str ) 
	{
			toggle( document.getElementById( 'search' + str ), '#FFFFCC' );
			
			if( jQuery.inArray( $('#txt_dtls_id' + str).val(), selected_dtls_id ) == -1 ) {
				selected_dtls_id.push( $('#txt_dtls_id' + str).val() );
				selected_id.push( $('#txt_mst_id' + str).val() );
				selected_reqsition.push( $('#txt_req_no' + str).val() );
			}
			else {
				for( var i = 0; i < selected_dtls_id.length; i++ ) {
 					if( selected_dtls_id[i] == $('#txt_dtls_id' + str).val() ) break;
				}
				selected_dtls_id.splice( i, 1 );
				selected_id.splice( i, 1 );
				selected_reqsition.splice( i, 1 );
			}
			var mst_id =''; var dtls_id =''; var req_no ='';
			for( var i = 0; i < selected_dtls_id.length; i++ ) {
				dtls_id += selected_dtls_id[i] + ',';
				mst_id += selected_id[i] + ',';
				req_no += selected_reqsition[i] + ',';
			}
			dtls_id	= dtls_id.substr( 0, dtls_id.length - 1 );
			mst_id 	= mst_id.substr( 0, mst_id.length - 1 );
			req_no 	= req_no.substr( 0, req_no.length - 1 );
			
			$('#txt_dtls_id').val( dtls_id );
			$('#txt_mst_id').val( mst_id );
			$('#txt_req_no').val( req_no );
	}
	
	/*function reset_hidden()
	{
		if($("#txt_selected").val()=="")
		{
			$("#txt_selected").val('');
			$("#txt_selected_id").val('');
			$("#txt_selected_job").val(''); 			
 		}
		else
		{
			var selectID = $('#txt_selected_id').val().split(",");
			var selectName = $('#txt_selected').val().split(",");
			var selectJob = $('#txt_selected_job').val().split(",");
			for(var i=0;i<selectID.length;i++)
			{
				selected_id.push( selectID[i] );
				selected_name.push( selectName[i] );
				selected_job.push( selectJob[i] );
			}
		}
	}*/
	
	
    </script>
</head>
<body>
<div align="center" style="width:100%;" >
<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
 		<table width="750" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all" align="center">
            <thead>
                <th width="250">Enter Requisition Number</th>
                <th width="300">Requisition Date Range</th>
                <th ><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>
            </thead>
            <tr class="general">
                <td >				
                    <input type="text" style="width:180px" class="text_boxes"  name="txt_req_no" id="txt_req_no"  />			
                </td>
                <td align="center">
                    <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:100px"> To
                    <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:100px">
                </td>
                <td align="center">
                    <input type="button" name="btn_show" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_req_no').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>+'_'+'<? echo $garments_nature; ?>'+'_'+'<? echo $txt_req_dtls_id; ?>', 'create_req_search_list_view', 'search_div', 'yarn_work_order_controller', 'setFilterGrid(\'table_body\',-1)');set_all();" style="width:100px;" />
                </td>
            </tr>
            <tr>
                <td colspan="3" align="center" height="40" valign="middle">
                    <? echo load_month_buttons(1);  ?>
                </td>
            </tr>
        </table>
        <div style="margin-top:5px" id="search_div"></div>    
        <table width="750" cellspacing="0" cellpadding="0" style="border:none" align="center">
            <tr>
                <td align="center" height="30" valign="bottom">
                    <div style="width:100%"> 
                        <div style="width:50%; float:left" align="left">
                            <input type="checkbox" name="check_all" id="check_all" onClick="check_all_data()" /> Check / Uncheck All
                        </div>
                        <div style="width:50%; float:left" align="left">
                            <input type="hidden" id="txt_dtls_id" value="<? //echo $txt_buyer_po; ?>"  /> <!--req dtls id here -->
                            <input type="hidden" id="txt_mst_id" value="<? //echo $txt_buyer_po_no; ?>"  /> <!--req mst here -->
                            <input type="hidden" id="txt_req_no" value="<? //echo $txt_buyer_po_no; ?>"  /> <!--req number here -->
                            <input type="button" name="close" onClick="parent.emailwindow.hide();" class="formbutton" value="Close" style="width:100px" />
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </form>
    </div>
    </body>           
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </html> 
    <?
}


if($action=="create_req_search_list_view")
{
 	extract($_REQUEST); 
	//echo $data;die;
	$ex_data = explode("_",$data);
	$txt_req_no = $ex_data[0];
	$txt_date_from = $ex_data[1];
	$txt_date_to = $ex_data[2];
	$company = $ex_data[3];
	$garments_nature = $ex_data[4];
	$txt_req_dtls_id=$ex_data[5];
	$sql_cond="";
	if($txt_date_from!="" && $txt_date_to!="")
	{
		if($db_type==0)
		{
			$txt_date_from=change_date_format($txt_date_from,'yyyy-mm-dd');
			$txt_date_to=change_date_format($txt_date_to,'yyyy-mm-dd');
		}
		else if($db_type==2)
		{
			$txt_date_from=change_date_format($txt_date_from,'','',-1);
			$txt_date_to=change_date_format($txt_date_to,'','',-1);
		}
		$sql_cond=" and a.requisition_date between '$txt_date_from' and '$txt_date_to' ";
	}
	if($txt_req_no!="")
	{
		$sql_cond.=" and a.requ_prefix_num=$txt_req_no";
	}
	
	if($txt_req_dtls_id=="") $txt_req_dtls_id=0;
	$prev_req_wo=return_library_array("SELECT requisition_dtls_id, sum(supplier_order_quantity) as supplier_order_quantity from  wo_non_order_info_dtls where status_active=1 and requisition_dtls_id>0 and requisition_dtls_id not in($txt_req_dtls_id) group by requisition_dtls_id  order by requisition_dtls_id","requisition_dtls_id","supplier_order_quantity");
	
	$sql="select a.id as mst_id, a.requ_no, a.supplier_id, a.requisition_date, a.delivery_date, b.id as dtls_id, b.job_id, b.job_no, b.buyer_id, b.style_ref_no, b.color_id, b.quantity as req_qnty from  inv_purchase_requisition_mst a, inv_purchase_requisition_dtls b where a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.entry_form=70 and a.company_id=$company $sql_cond order by a.requ_no";
	//echo $sql;
	$sql_result=sql_select($sql);
	?>
    <div style="width:920px;">
     	<table cellspacing="0" width="100%" class="rpt_table" border="1" rules="all">
            <thead>
                <th width="40">SL</th>
                <th width="130">Req No</th>
                <th width="120">Job No</th>
                <th width="130">Style</th>
                <th width="120">Buyer</th>
                <th width="110">Color</th>
                <th width="100">Req Qnty</th>
                <th width="75">Req Date</th>
                <th >Delivery Date</th>
             </thead>
     	</table>
     </div>
     <div style="width:920px; max-height:230px;overflow-y:scroll;" >	 
        <table cellspacing="0" width="902" class="rpt_table" id="table_body" border="1" rules="all">
			<?
			$i=1; $req_row_id='';
			$txt_req_dtls_id_arr=explode(",",$txt_req_dtls_id);
            foreach( $sql_result as $row )
            {
				if($row[csf("req_qnty")]>$prev_req_wo[$row[csf("dtls_id")]])
				{
					if( in_array($row[csf('dtls_id')],$txt_req_dtls_id_arr)) 
					{
						if($req_row_id=="") $req_row_id=$i; else $req_row_id.=",".$i;
					}
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					?>
					<tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i; ?>" style="text-decoration:none;cursor:pointer;" onClick="js_set_value(<? echo $i;?>)"> 
						<td width="40" align="center">
							<? echo $i; ?>
							<input type="hidden" name="txt_mst_id[]" id="txt_mst_id<? echo $i ?>" value="<? echo $row[csf('mst_id')]; ?>"/>
							<input type="hidden" name="txt_dtls_id[]" id="txt_dtls_id<? echo $i ?>" value="<? echo $row[csf('dtls_id')]; ?>"/>
							<input type="hidden" name="txt_req_no[]" id="txt_req_no<? echo $i ?>" value="<? echo $row[csf('requ_no')]; ?>"/>
						</td>
						<td width="130" align="center"><? echo $row[csf("requ_no")]; ?></td>
						<td width="120" align="center"><? echo $row[csf("job_no")]; ?></td>
						<td width="130" align="center"><? echo $row[csf("style_ref_no")]; ?></td>
						<td width="120"><? echo $buyer_arr[$row[csf("buyer_id")]];  ?></td>	
						<td width="110"><p><? echo $row[csf("color_id")]; ?></p></td>
						<td width="100" align="right"><? echo $row[csf("req_qnty")];?> </td>
						<td width="75" align="center"><? echo change_date_format($row[csf("requisition_date")]);?> </td>
						<td align="center"><? echo change_date_format($row[csf("delivery_date")]);?></td>
					</tr>
					<? 
					$i++;
				}
             }
   			?>
            <input type="hidden" name="txt_req_row_id" id="txt_req_row_id" value="<? echo $req_row_id; ?>"/>
		</table> 
	</div> 
    <?
	
}



if($action=="show_dtls_listview")
{
	extract($_REQUEST); 
	$data_exp = explode("***",$data);
	$break_down_id = $data_exp[0];
	$job_numbers ="'".implode("','",array_unique(explode(",",$data_exp[1])))."'";

 	$yarn_count_arr=return_library_array("select id,yarn_count from lib_yarn_count",'id','yarn_count');
	$costing_per_id_library=return_library_array( "select job_no, costing_per from wo_pre_cost_mst where job_no in(".$job_numbers.")", "job_no", "costing_per");
	
	$woQnty_arr=array();
	$wo_sql=sql_select("select po_breakdown_id, yarn_count, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, sum(supplier_order_quantity) as qnty from wo_non_order_info_dtls where po_breakdown_id in ($break_down_id) and status_active=1 and is_deleted=0 group by po_breakdown_id, yarn_count, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type");
	foreach($wo_sql as $resultRow)
	{
		$woQnty_arr[$resultRow[csf("po_breakdown_id")]][$resultRow[csf("yarn_count")]][$resultRow[csf("yarn_comp_type1st")]][$resultRow[csf("yarn_comp_percent1st")]][$resultRow[csf("yarn_comp_type2nd")]][$resultRow[csf("yarn_comp_percent2nd")]][$resultRow[csf("yarn_type")]] = $resultRow[csf("qnty")];
	}
	
	if($db_type==2 || $db_type==1 )
	{
	$sql="select a.id as po_id, a.plan_cut, a.po_number, b.job_no, b.count_id, b.copm_one_id, b.percent_one, b.copm_two_id, b.percent_two, b.type_id, sum(b.cons_qnty) as qnty, b.rate, c.total_set_qnty as ratio from wo_po_break_down a, wo_pre_cost_fab_yarn_cost_dtls b, wo_po_details_master c where a.job_no_mst=b.job_no and a.job_no_mst=c.job_no and b.job_no in (".$job_numbers.") and b.status_active=1 and b.is_deleted=0 group by a.id, b.count_id, b.copm_one_id, b.percent_one, b.copm_two_id, b.percent_two, b.type_id, a.plan_cut,a.po_number, b.job_no, b.rate, c.total_set_qnty";
	}
	else if ($db_type==0)
	{
		$sql="select a.id as po_id, a.plan_cut, a.po_number, b.job_no, b.count_id, b.copm_one_id, b.percent_one, b.copm_two_id, b.percent_two, b.type_id, sum(b.cons_qnty) as qnty, b.rate, c.total_set_qnty as ratio from wo_po_break_down a, wo_pre_cost_fab_yarn_cost_dtls b, wo_po_details_master c where a.job_no_mst=b.job_no and a.job_no_mst=c.job_no and b.job_no in (".$job_numbers.") and b.status_active=1 and b.is_deleted=0 group by a.id, b.count_id, b.copm_one_id, b.percent_one, b.copm_two_id, b.percent_two, b.type_id";
	}
	//echo $sql;
	$result=sql_select($sql);
	 
	if( count($result)==0 ){ echo "No Data Found";die;}
	?>
    <div style="width:1150px;" align="left">
    <table cellspacing="0" width="100%" class="rpt_table" id="tbl_details" border="1" rules="all">
        <thead>
            <tr>
                <th>PO</th>
                <th class="must_entry_caption">Color</th>
                <th>Count</th>
                <th>Composition</th>
                <th>%</th>
                <th style="display:none">Comp 2</th>
                <th style="display:none">%</th>
                <th>Yarn Type</th>
                <th>UOM</th>
                <th>Quantity</th>
                <th>Rate</th>
                <th>Value</th>
                <th>In-house Date</th>
                <th>Remarks</th>
                <th>Action</th>
            </tr>    
        </thead>
		<?
        $i=1;
        foreach($result as $row)
        {
            $dzn_qnty=0; $cons_qnty=0; $cons_balance_qnty=0; 
            if($costing_per_id_library[$row[csf('job_no')]]==1) $dzn_qnty=12;
            else if($costing_per_id_library[$row[csf('job_no')]]==3) $dzn_qnty=12*2;
            else if($costing_per_id_library[$row[csf('job_no')]]==4) $dzn_qnty=12*3;
            else if($costing_per_id_library[$row[csf('job_no')]]==5) $dzn_qnty=12*4;
            else $dzn_qnty=1;
            
            $dzn_qnty=$dzn_qnty*$row[csf('ratio')];
            $plan_cut_qnty=$row[csf('plan_cut')]*$row[csf('ratio')];
            $cons_qnty=$plan_cut_qnty*($row[csf('qnty')]/$dzn_qnty);
            
            $wo_qnty=$woQnty_arr[$row[csf("po_id")]][$row[csf("count_id")]][$row[csf("copm_one_id")]][$row[csf("percent_one")]][$row[csf("copm_two_id")]][$row[csf("percent_two")]][$row[csf("type_id")]];
            
            $cons_balance_qnty=$cons_qnty-$wo_qnty;
            $amount=$cons_balance_qnty*$row[csf('rate')];
        ?>		
            <tr class="general" id="<? echo $i;?>">
                <td width="130">
                    <input type="text" name="txt_po_<? echo $i;?>" id="txt_po_<? echo $i;?>" class="text_boxes" style="width:130px" value="<? echo $row[csf('po_number')]; ?>" disabled readonly />
                    <input type="hidden" name="txt_po_brakdown_id_<? echo $i;?>" id="txt_po_brakdown_id_<? echo $i;?>" value="<? echo $row[csf('po_id')]; ?>" disabled readonly />
                    <input type="hidden" name="txt_row_id_<? echo $i;?>" id="txt_row_id_<? echo $i;?>" value="" />
                </td>
                <td width="80">
                    <input type="text" name="txt_color_<? echo $i;?>" id="txt_color_<? echo $i;?>" class="text_boxes" onKeyPress="colorName(<? echo $i;?>)" onKeyUp="fn_copy_color(<? echo $i;?>)" style="width:80px" value="" />
                    <input type="hidden" id="hidden_colorID_<? echo $i;?>" value="" disabled  />
                </td>
                <td width="100">
                    <?
                        echo create_drop_down( "cbocount_".$i, 100, $yarn_count_arr,"", 1, "Select", $row[csf("count_id")], "",1 );
                    ?>
                </td>
                <td width="200">
                    <?  echo create_drop_down( "cbocompone_".$i, 200, $composition,"", 1, "-- Select --", $row[csf("copm_one_id")], "",1,"" ); ?></td>
                <td width="40"><input type="text" id="percentone_<? echo $i; ?>"  name="percentone_<? echo $i; ?>" class="text_boxes_numeric" style="width:30px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_one')" value="<? echo $row[csf("percent_one")];  ?>" disabled  /></td>
                <td width="100" style="display:none"><?  echo create_drop_down( "cbocomptwo_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("copm_two_id")], "control_composition($i,this.id,'percent_two')",1,"" ); ?></td>
                <td width="40" style="display:none"><input type="text" id="percenttwo_<? echo $i; ?>"  name="percenttwo_<? echo $i; ?>" class="text_boxes_numeric" style="width:30px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_two')" value="<? echo $row[csf("percent_two")];  ?>" disabled /></td>
                <td width="80">
                    <?
                        echo create_drop_down( "cbotype_".$i, 80, $yarn_type,"", 1, "Select", $row[csf("type_id")], "",1 );
                    ?> 
                </td> 
                <td width="50">
                    <?
                        echo create_drop_down( "cbo_uom_".$i, 50, $unit_of_measurement,"", 1, "Select", 12, "",1 ); 
                    ?>      
                </td>
                <td width="50">
                    <input type="text" name="txt_quantity_<? echo $i;?>" id="txt_quantity_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric" style="width:50px;" value="<? echo number_format($cons_balance_qnty,2,".","");?>" />
                </td>
                <td width="50">
                    <input type="text" name="txt_rate_<? echo $i;?>" id="txt_rate_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric"  style="width:50px;" value="<? echo $row[csf('rate')];?>" />
                </td>
                <td width="80">
                    <input type="text" name="txt_amount_<? echo $i;?>" id="txt_amount_<? echo $i;?>" class="text_boxes_numeric" style="width:80px;" value="<? echo number_format($amount,2,".",""); ?>" readonly />
                </td>
                <td width="65">
                    <input type="text" name="txt_inhouse_date_<? echo $i;?>" id="txt_inhouse_date_<? echo $i;?>" class="datepicker" style="width:60px;" readonly />
                </td>
                <td width="80">
                    <input type="text" name="txt_remarks_<? echo $i;?>" id="txt_remarks_<? echo $i;?>" class="text_boxes" style="width:80px;" />
                </td>
                <td >
                     <input type="button" id="decreaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'decrease');" />
                </td> 
            </tr>
		<? 
        $i++;
        } 
        ?>
    </table>
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </div>
	<?	
	exit();
}

if($action=="show_req_dtls_listview")
{
	extract($_REQUEST); 
	$data_exp = explode("***",$data);
	$req_dtls_id_all = $data_exp[0];
	$update_id=str_replace("'","",$data_exp[2]);
	$req_mst_id_all =implode(",",array_unique(explode(",",$data_exp[1])));
 	$yarn_count_arr=return_library_array("select id,yarn_count from lib_yarn_count",'id','yarn_count');
 	$buyer_short_name_arr=return_library_array("select id,short_name from lib_buyer",'id','short_name');
	$color_arr=return_library_array( "select id, color_name from  lib_color", "id", "color_name");
	$update_wo_data_arr=array();
	
	if($update_id!="")
	{
		$sql_wo_update=sql_select("select id as wo_dtls_id, requisition_dtls_id, supplier_order_quantity, amount from wo_non_order_info_dtls where mst_id=$update_id and status_active=1 and is_deleted=0");
		foreach($sql_wo_update as $row)
		{
			$update_wo_data_arr[$row[csf("requisition_dtls_id")]]['requisition_dtls_id']=$row[csf("requisition_dtls_id")];
			$update_wo_data_arr[$row[csf("requisition_dtls_id")]]['wo_dtls_id']=$row[csf("wo_dtls_id")];
			$update_wo_data_arr[$row[csf("requisition_dtls_id")]]['supplier_order_quantity']=$row[csf("supplier_order_quantity")];
			$update_wo_data_arr[$row[csf("requisition_dtls_id")]]['amount']=$row[csf("amount")];
		}
	}
	
	
	$sql_wo=sql_select("select requisition_dtls_id, sum(supplier_order_quantity) as supplier_order_quantity, sum(amount) as amount from  wo_non_order_info_dtls where status_active=1 and is_deleted=0 group by requisition_dtls_id");
	$prev_wo_qnty_arr=array();
	foreach($sql_wo as $row)
	{
		$prev_wo_qnty_arr[$row[csf("requisition_dtls_id")]]["supplier_order_quantity"]=$row[csf("supplier_order_quantity")];
		$prev_wo_qnty_arr[$row[csf("requisition_dtls_id")]]["amount"]=$row[csf("amount")];
	}
	
	$sql="select a.id as mst_id, a.requ_prefix_num, a.requ_no, b.id as dtls_id, b.job_id, b.job_no, b.buyer_id, b.style_ref_no, b.color_id, b.count_id, b.composition_id, b.com_percent, b.yarn_type_id, b.cons_uom, b.quantity as req_qnty, b.rate, b.yarn_inhouse_date, b.remarks 
	from inv_purchase_requisition_mst a, inv_purchase_requisition_dtls b 
	where a.id=b.mst_id and a.id in($req_mst_id_all) and b.id in ($req_dtls_id_all) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.entry_form=70";
	//echo $sql."<br>";
	$result=sql_select($sql);
	 
	if( count($result)==0 ){ echo "No Data Found";die;}
	?>
    <div style="width:1150px;" align="left">
    <table cellspacing="0" width="1150" class="rpt_table" id="tbl_details" border="1" rules="all">
        <thead>
            <tr>
                <th width="40">Req. No</th>
                <th width="100">Job No</th>
                <th width="50">Buyer</th>
                <th width="80">Style</th>
                <th width="70">Yarn Color</th>
                <th width="60">Count</th>
                <th width="100">Composition</th>
                <th width="25">%</th>
                <th width="70">Yarn Type</th>
                <th width="40">UOM</th>
                <th width="60">Req. Qnty</th>
                <th width="60">WO. Qnty</th>
                <th width="50">Rate</th>
                <th width="80">Value</th>
                <th width="65">Yarn Inhouse Date</th>
                <th width="80">Remarks</th>
                <th>Act.</th>
            </tr>    
        </thead>
        <tbody>
		<?
        $i=1;$dtls_found_arr=array();
        foreach($result as $row)
        {
            if($row[csf('yarn_inhouse_date')]!="" && $row[csf('yarn_inhouse_date')]!="0000-00-00") $inhouse_date=change_date_format($row[csf('yarn_inhouse_date')]); else $inhouse_date="&nbsp;";
			
			$req_qnty=(($row[csf("req_qnty")]+$update_wo_data_arr[$row[csf("dtls_id")]]['supplier_order_quantity'])-$prev_wo_qnty_arr[$row[csf("dtls_id")]]["supplier_order_quantity"]);
			
			if($update_wo_data_arr[$row[csf("dtls_id")]]['supplier_order_quantity']>0)
			{
				$wo_req_qnty=$update_wo_data_arr[$row[csf("dtls_id")]]['supplier_order_quantity'];
				$wo_req_amt=$update_wo_data_arr[$row[csf("dtls_id")]]['amount'];
			}
			else
			{
				$wo_req_qnty=$req_qnty;
				$wo_req_amt=$req_qnty*$row[csf('rate')];
			}
			//$dtls_found_arr[]=$temp_update_array[$row[csf("dtls_id")]];
        	?>		
            <tr class="general" id="<? echo $i;?>" align="center">
                <td>
                    <input type="text" name="txt_req_pre_<? echo $i;?>" id="txt_req_pre_<? echo $i;?>" class="text_boxes" style="width:30px" value="<? echo $row[csf("requ_prefix_num")];?>" disabled readonly />
                    <input type="hidden" name="txt_req_<? echo $i;?>" id="txt_req_<? echo $i;?>" class="text_boxes" style="width:30px" value="<? echo $row[csf("requ_no")];?>" disabled readonly />
                    <input type="hidden" name="txt_req_dtls_id_<? echo $i;?>" id="txt_req_dtls_id_<? echo $i;?>" class="text_boxes"  value="<? echo $row[csf("dtls_id")];?>" disabled readonly />
                    <input type="hidden" name="txt_po_<? echo $i;?>" id="txt_po_<? echo $i;?>" class="text_boxes"  value="" disabled readonly />
                    <input type="hidden" name="txt_po_brakdown_id_<? echo $i;?>" id="txt_po_brakdown_id_<? echo $i;?>" value="" disabled readonly />
                    <input type="hidden" name="txt_row_id_<? echo $i;?>" id="txt_row_id_<? echo $i;?>" value="" />
                </td>
                <td>
                    <input type="text" name="txt_job_<? echo $i;?>" id="txt_job_<? echo $i;?>" class="text_boxes" style="width:90px" value="<? echo $row[csf("job_no")];?>" disabled readonly />
                    <input type="hidden" name="txt_job_id_<? echo $i;?>" id="txt_job_id_<? echo $i;?>" class="text_boxes" value="<? echo $row[csf("job_id")];?>" disabled readonly />
                </td>
                <td >
                    <input type="text" name="txt_buyer_<? echo $i;?>" id="txt_buyer_<? echo $i;?>" class="text_boxes" style="width:50px" value="<? echo $buyer_short_name_arr[$row[csf("buyer_id")]];?>" readonly disabled/>
                    <input type="hidden" name="txt_buyer_id_<? echo $i;?>" id="txt_buyer_id_<? echo $i;?>" value="<? echo $row[csf("buyer_id")];?>" disabled  />
                </td>
                <td >
                     <input type="text" name="txt_style_<? echo $i;?>" id="txt_style_<? echo $i;?>" class="text_boxes" style="width:75px" value="<? echo $row[csf("style_ref_no")];?>" readonly disabled />
                </td>
                <td >
                    <input type="text" name="txt_color_<? echo $i;?>" id="txt_color_<? echo $i;?>" class="text_boxes" style="width:70px" value="<? echo $color_arr[$row[csf("color_id")]];?>" readonly disabled />
                    <input type="hidden" name="hidden_colorID_<? echo $i;?>" id="hidden_colorID_<? echo $i;?>" value="<? echo $row[csf("color_id")];?>" disabled  />
                </td>
                <td >
                    <?
                        echo create_drop_down( "cbocount_".$i, 50, $yarn_count_arr,"", 1, "Select", $row[csf("count_id")], "",1 );
                    ?>
                </td>
                <td>
                    <?  echo create_drop_down( "cbocompone_".$i, 90, $composition,"", 1, "-- Select --", $row[csf("composition_id")], "",1,"" ); ?></td>
                <td ><input type="text" id="percentone_<? echo $i; ?>"  name="percentone_<? echo $i; ?>" class="text_boxes_numeric" style="width:20px" value="<? echo $row[csf("com_percent")];  ?>" disabled  /></td>
                
                <td  style="display:none"><?  echo create_drop_down( "cbocomptwo_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("copm_two_id")], "control_composition($i,this.id,'percent_two')",1,"" ); ?></td>
                
                <td>
                <?
					echo create_drop_down( "cbotype_".$i, 70, $yarn_type,"", 1, "Select", $row[csf("yarn_type_id")], "",1 );
				?> 
                </td>
                <td  style="display:none"><input type="text" id="percenttwo_<? echo $i; ?>"  name="percenttwo_<? echo $i; ?>" class="text_boxes_numeric" style="width:30px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_two')" value="<? echo $row[csf("percent_two")];  ?>" disabled /></td>
                <td>
                    <?
                        echo create_drop_down( "cbo_uom_".$i, 40, $unit_of_measurement,"", 1, "Select", 12, "",1 ); 
                    ?> 
                </td> 
                <td > <input type="text" name="txt_req_qnty_<? echo $i;?>" id="txt_req_qnty_<? echo $i;?>"  class="text_boxes_numeric" style="width:60px;" value="<? echo number_format($req_qnty,2,".","");?>" readonly disabled /></td>
                <td>
                    <input type="text" name="txt_quantity_<? echo $i;?>" id="txt_quantity_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric" style="width:60px;" value="<? echo number_format($wo_req_qnty,2,".",""); ?>" />
                </td>
                <td >
                    <input type="text" name="txt_rate_<? echo $i;?>" id="txt_rate_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric"  style="width:50px;" value="<? echo number_format($row[csf('rate')],4,".","");?>" />
                </td>
                <td>
                    <input type="text" name="txt_amount_<? echo $i;?>" id="txt_amount_<? echo $i;?>" class="text_boxes_numeric" style="width:75px;" value="<? echo number_format($wo_req_amt,2,".",""); ?>" readonly />
                </td>
                <td>
                    <input type="text" name="txt_inhouse_date_<? echo $i;?>" id="txt_inhouse_date_<? echo $i;?>" class="text_boxes_numeric" style="width:60px;" value="<?  echo $inhouse_date; ?>" readonly />
                </td>
                <td width="80">
                    <input type="text" name="txt_remarks_<? echo $i;?>" id="txt_remarks_<? echo $i;?>" class="text_boxes" style="width:75px;" value="<? echo $row[csf("remarks")];  ?>" />
                </td>
                <td>
                     <input type="button" id="decreaserow_<? echo $i;?>" style="width:25px" class="formbuttonplasminus" value="-" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'decrease');" />
                </td> 
            </tr>
		<? 
        $i++;
        }
		 
		/*$arr_diveation=array_diff($temp_update_array,$dtls_found_arr);
		if(!empty($arr_diveation))
		{
			$del_wo_dtls_id=implode(",",$arr_diveation);
		}*/
        ?>
        
        </tbody>
    </table>
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </div>
	<?	
	exit();
}

if($action=="terms_condition_popup")
{
	echo load_html_head_contents("Order Search","../../../", 1, 1, $unicode,1);
	extract($_REQUEST);
	$terms_sql = sql_select("select id,terms from lib_terms_condition order by id");
	$terms_name = "";
	foreach( $terms_sql as $result )
	{ 
		$terms_name.= '{value:"'.$result[csf('terms')].'",id:'.$result[csf('id')]."},";
	}
	?>
	<script>
	
		function termsName(rowID)
		{
			$("#termsconditionID_"+rowID).val('');
			 
			$(function() {
				var terms_name = [<? echo substr($terms_name, 0, -1); ?>]; 
				$("#termscondition_"+rowID).autocomplete({
					source: terms_name,			
					select: function (event, ui) { 
						$("#termscondition_"+rowID).val(ui.item.value); // display the selected text
						$("#termsconditionID_"+rowID).val(ui.item.id); // save selected id to hidden input
					} 
				});
			});
		}
	 
		function add_break_down_tr(i) 
		{
			var row_num=$('#tbl_termcondi_details tr').length-1;
			if (row_num!=i)
			{
				return false;
			}
			else
			{
				i++;
				
				$("#tbl_termcondi_details tr:last").clone().find("input,select").each(function() {
					$(this).attr({
					  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ i },
					  'name': function(_, name) { return name + i },
					  'value': function(_, value) { return value }              
					});  
				  }).end().appendTo("#tbl_termcondi_details"); 
				$("#tbl_termcondi_details tr:last td:first").html(i);    
				$('#termscondition_'+i).removeAttr("onKeyPress").attr("onKeyPress","termsName("+i+");"); 
				$('#termscondition_'+i).removeAttr("onKeyUp").attr("onKeyUp","termsName("+i+");");   
				$('#increase_'+i).removeAttr("onClick").attr("onClick","add_break_down_tr("+i+");");
				$('#decrease_'+i).removeAttr("onClick").attr("onClick","fn_deletebreak_down_tr("+i+")");
				$('#termscondition_'+i).val("");
				$('#termsconditionID_'+i).val("");
			}
		}
	
		function fn_deletebreak_down_tr(rowNo) 
		{   
			var numRow = $('table#tbl_termcondi_details tbody tr').length; 
			if(numRow==rowNo && rowNo!=1)
			{
				$('#tbl_termcondi_details tbody tr:last').remove();
			}
			
		}
	
		function fnc_work_order_terms_condition( operation )
		{
			var row_num=$('#tbl_termcondi_details tr').length-1;
			var data_all="";
			for (var i=1; i<=row_num; i++)
			{			
				if (form_validation('termscondition_'+i,'Term Condition')==false)
				{
					return;
				}
				data_all=data_all+get_submitted_data_string('txt_wo_number*termscondition_'+i+'*termsconditionID_'+i,"../../../");
			}
			var data="action=save_update_delete_terms_condition&operation="+operation+'&total_row='+row_num+data_all;
			//freeze_window(operation);
			http.open("POST","yarn_work_order_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fnc_yarn_order_terms_condition_reponse;
		}
	
		function fnc_yarn_order_terms_condition_reponse()
		{
			if(http.readyState == 4) 
			{
				//alert(http.responseText);
				var reponse=trim(http.responseText).split('**');
				if (reponse[0].length>2) reponse[0]=10;
				if(reponse[0]==0 || reponse[0]==1)
				{
					parent.emailwindow.hide();
				}
			}
		}
	
	</script>
	</head>
	<body>
	<div align="center" style="width:100%;" >
    <? echo load_freeze_divs ("../../../",$permission,1); ?>
	<fieldset>
		   <form id="termscondi_1" autocomplete="off">
				<input type="hidden" id="txt_wo_number" name="txt_wo_number" value="<? echo str_replace("'","",$update_id) ?>"/>
				<table width="650" cellspacing="0" class="rpt_table" border="0" id="tbl_termcondi_details" rules="all">
                    <thead>
                        <tr>
                            <th width="50">Sl</th><th width="530">Terms</th><th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?
                    $terms_and_conditionID = return_field_value("terms_and_condition","wo_non_order_info_mst","id = $update_id");  
                    $flag=0;
                    if($terms_and_conditionID=="") 
                        $condd = " is_default=1"; 
                    else
                    { 
                        $condd = " id in ($terms_and_conditionID)";
                        $flag=1;
                    }
                    $data_array=sql_select("select id, terms from lib_terms_condition where $condd order by id");
                    if( count($data_array)>0 )
                    {
                        $i=0;
                        foreach( $data_array as $row )
                        {
                            $i++;
                            ?>
                            <tr id="settr_1" align="center">
                                <td>
									<? echo $i;?>
                                </td>
                                <td>
                                    <input type="text" id="termscondition_<? echo $i;?>"   name="termscondition_<? echo $i;?>" style="width:95%"  class="text_boxes"  value="<? echo $row[csf('terms')]; ?>" onKeyPress="termsName(<? echo $i;?>)" onKeyUp="termsName(<? echo $i;?>)" /> 
                                    <input type="hidden" id="termsconditionID_<? echo $i;?>"  name="termsconditionID_<? echo $i;?>" value="<? echo $row[csf('id')]; ?>"  readonly />
                                    </td>
                                    <td> 
                                    <input type="button" id="increase_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $i; ?> )" />
                                    <input type="button" id="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_deletebreak_down_tr(<? echo $i; ?>);" />
                                </td>
                            </tr>
                            <?
                        }
                    }
                    ?>
                </tbody>
            </table>
            <table width="650" cellspacing="0" class="" border="0">
                <tr>
                    <td align="center" height="15" width="100%"> </td>
                </tr>
                <tr>
                    <td align="center" width="100%" class="button_container">
						<?
                            echo load_submit_buttons( $permission, "fnc_work_order_terms_condition", 0,0 ,"reset_form('termscondi_1','','','','')",1) ; 
                        ?>
                    </td> 
                </tr>
            </table>
        </form>
    </fieldset>
	</div>
	</body>           
	<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
	exit();
}

if($action=="save_update_delete_terms_condition")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	if ($operation==0)  // Insert Here
	{
		$con = connect();
		if($db_type==0) mysql_query("BEGIN");
		
		 
		$terms_sql = sql_select("select id,terms from lib_terms_condition order by id");
		$terms_name = array();
		foreach( $terms_sql as $result )
		{ 
			$terms_name[$result[csf('terms')]] = $result[csf('id')];
		}
		 
		$id=return_next_id( "id", "lib_terms_condition", 1 );
		$field_array = "id,terms"; $data_array = "";
		$idsArr = "";$j=0;
		for ($i=1;$i<=$total_row;$i++)
		{
			 $termscondition = "termscondition_".$i;
			 $termscondition = $$termscondition;
			 $termsconditionID = "termsconditionID_".$i;
			 $termsconditionID = $$termsconditionID;
			 if(str_replace("'","",$termsconditionID) == "")
			 {
				 $j++;
				 if ($j!=1){ $data_array .=",";}
				 $data_array .="(".$id.",".$termscondition.")";
				 $idsArr[]=$id;
				 $id=$id+1;				 
			 }
			 else
			 {
				 $idsArr[]=str_replace("'","",$termsconditionID);
			 }
		 }
		
		//echo "insert into lib_terms_condition (".$field_array.") values ".$data_array."";die;
 		if($data_array!="")
		{
			$CondrID=sql_insert("lib_terms_condition",$field_array,$data_array,0);
		}
		
		
		foreach($idsArr as $value)
		{
		   $value = str_replace("'","",$value);
		}
		$idsArr = implode(",", $idsArr);
		$rID=true;
		$rID = sql_update("wo_non_order_info_mst","terms_and_condition","'$idsArr'","id",str_replace("'","",$txt_wo_number),1);
		if($db_type==0)
		{
			if( $rID && $data_array!="" && $CondrID){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else if($rID && $data_array==""){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		//oci_commit($con); oci_rollback($con); 
		if($db_type==2 || $db_type==1 )
		{
			if( $rID && $data_array!="" && $CondrID){
				oci_commit($con);  
				echo "0**";
			}
			else if($rID && $data_array==""){
				oci_commit($con); 
				echo "0**";
			}
			else{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==1)  // Update Here
	{
		$con = connect();
		if($db_type==0) mysql_query("BEGIN");
		
	//	if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}		
		 
		$terms_sql = sql_select("select id,terms from lib_terms_condition order by id");
		$terms_name = array();
		foreach( $terms_sql as $result )
		{ 
			$terms_name[$result[csf('terms')]] = $result[csf('id')];
		}
		 
		$id=return_next_id( "id", "lib_terms_condition", 0 );
		$field_array = "id,terms"; $data_array = "";
		$idsArr = "";$j=0;
		for ($i=1;$i<=$total_row;$i++)
		{
			 $termscondition = "termscondition_".$i;
			 $termscondition = $$termscondition;
			 $termsconditionID = "termsconditionID_".$i;
			 $termsconditionID = $$termsconditionID;
			 if(str_replace("'","",$termsconditionID) == "")
			 {
				 $j++;
				 if ($j!=1){ $data_array .=",";}
				 $data_array .="(".$id.",".$termscondition.")";
				 $idsArr[]=$id;
				 $id=$id+1;				 
			 }
			 else
			 {
				 $idsArr[]=$termsconditionID;
			 }
		 }
		
 		if($data_array!="")
		{
			$CondrID=sql_insert("lib_terms_condition",$field_array,$data_array,1);
		}
		
		foreach($idsArr as &$value)
		{
		   $value = str_replace("'","",$value);
		}
		$idsArr = implode(",", $idsArr);
		$rID = sql_update("wo_non_order_info_mst","terms_and_condition","'$idsArr'","wo_number",$txt_wo_number,1);
		//echo $rID;die;
		//oci_commit($con); oci_rollback($con); 		
		//check_table_status( $_SESSION['menu_id'],0);		
		if($db_type==0)
		{
			if( $rID && $data_array!="" && $CondrID){
				oci_commit($con);  
				echo "0**";
			}
			else if($rID && $data_array==""){
				oci_commit($con);  
				echo "0**";
			}
			else{
				oci_rollback($con);
				echo "10**";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if( $rID && $data_array!="" && $CondrID){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else if($rID && $data_array==""){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}	
}

if($action=="save_update_delete")
{	
	$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  ); 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if ($operation==0) // Insert Here----------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
		//table lock here 
		//if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		if($db_type==0) $year_cond="YEAR(insert_date)"; 
		else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
		else $year_cond="";//defined Later
			
		// master table netry here---------------------------------------
		$id=return_next_id("id", "wo_non_order_info_mst", 1);
		$new_wo_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '', '', date("Y",time()), 5, "select wo_number_prefix,wo_number_prefix_num from wo_non_order_info_mst where company_name=$cbo_company_name and item_category=1  and $year_cond=".date('Y',time())." order by id desc ", "wo_number_prefix", "wo_number_prefix_num" ));
		
		$field_array_mst="id, garments_nature, wo_number_prefix, wo_number_prefix_num, wo_number, company_name, buyer_po, wo_date, supplier_id, attention, buyer_name, style, wo_basis_id, item_category, currency_id, delivery_date, source, pay_mode, do_no, remarks, inserted_by, insert_date";
		$data_array_mst="(".$id.",".$garments_nature.",'".$new_wo_number[1]."','".$new_wo_number[2]."','".$new_wo_number[0]."',".$cbo_company_name.",".$txt_buyer_po.",".$txt_wo_date.",".$cbo_supplier.",".$txt_attention.",".$txt_buyer_name.",".$txt_style.",".$cbo_wo_basis.",".$cbo_item_category.",".$cbo_currency.",".$txt_delivery_date.",".$cbo_source.",".$cbo_pay_mode.",".$txt_do_no.",".$txt_remarks.",'".$user_id."','".$pc_date_time."')";
		
 		//$rID=sql_insert("wo_non_order_info_mst",$field_array,$data_array,1);
		
		// details table entry here --------------------------------------
		
		
		$total_row = str_replace("'","",$total_row);
		$wo_basis=str_replace("'","",$cbo_wo_basis);
		if($wo_basis==1) // when wo basis requisition
		{
			$field_array_dtls="id, mst_id, requisition_dtls_id, job_id, job_no, buyer_id, style_no, requisition_no, po_breakdown_id, item_id, yarn_count, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, color_name, uom, req_quantity, supplier_order_quantity, rate, amount, yarn_inhouse_date,remarks,inserted_by,insert_date";
			$dtlsid=return_next_id("id", "wo_non_order_info_dtls", 1);
			$dtlsidform=return_next_id("id", "wo_non_order_info_dtls", 1);
			$data_array_dtls="";
			for($i=1;$i<=$total_row;$i++)
			{
				$txt_req = "txt_req_".$i;
				$txt_req_dtls_id = "txt_req_dtls_id_".$i;
				$txt_job = "txt_job_".$i;
				$txt_job_id = "txt_job_id_".$i;
				$txt_buyer_id = "txt_buyer_id_".$i;
				$txt_style = "txt_style_".$i;
				
				$po_breakdown_id = "txt_po_brakdown_id_".$i;
				$cbocount	 = "cbocount_".$i;
				$cbocompone	 = "cbocompone_".$i;
				$percentone	 = "percentone_".$i;
				$cbocomptwo	 = "cbocomptwo_".$i;
				$percenttwo	 = "percenttwo_".$i;
				$cbotype	 = "cbotype_".$i;
				
				$txt_color	 = "hidden_colorID_".$i;
				$cbo_uom	 = "cbo_uom_".$i;
				$txt_req_qnty  = "txt_req_qnty_".$i;
				$txt_quantity  = "txt_quantity_".$i;
				$txt_rate    = "txt_rate_".$i;
				$txt_amount  = "txt_amount_".$i;
				$txt_inhouse_date  = "txt_inhouse_date_".$i;
				$txt_remarks  = "txt_remarks_".$i;
				if(str_replace("'","",$$txt_inhouse_date)!="" && str_replace("'","",$$txt_inhouse_date)!='0000-00-00')
				{
					if($db_type==0) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'yyyy-mm-dd');
					else if($db_type==2) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'','',-1);
				}
				else
				{ 
					$txt_inhouse_date='';
				}
				
				if($$txt_quantity!="" || $$txt_rate!="")
				{
					if($data_array_dtls!="") $data_array_dtls .=",";
				
					$data_array_dtls .="(".$dtlsid.",".$id.",".$$txt_req_dtls_id.",".$$txt_job_id.",".$$txt_job.",".$$txt_buyer_id.",".$$txt_style.",".$$txt_req.",".$$po_breakdown_id.",0,".$$cbocount.",".$$cbocompone.",".$$percentone.",".$$cbocomptwo.",".$$percenttwo.",".$$cbotype.",".$$txt_color.",".$$cbo_uom.",".$$txt_req_qnty.",".$$txt_quantity.",".$$txt_rate.",".$$txt_amount.",'".$txt_inhouse_date."',".$$txt_remarks.",'".$user_id."','".$pc_date_time."')";
					$dtlsid=$dtlsid+1;
				}
			}	
		}
		else // when wo basis buyer po or independent
		{
			$field_array_dtls="id, mst_id, po_breakdown_id, item_id, yarn_count, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, color_name, uom, supplier_order_quantity, rate, amount, yarn_inhouse_date, remarks,inserted_by,insert_date";
			$dtlsid=return_next_id("id", "wo_non_order_info_dtls", 1);
			$dtlsidform=return_next_id("id", "wo_non_order_info_dtls", 1);
			$data_array_dtls="";
			for($i=1;$i<=$total_row;$i++)
			{
				$po_breakdown_id = "txt_po_brakdown_id_".$i;
				$cbocount	 = "cbocount_".$i;
				$cbocompone	 = "cbocompone_".$i;
				$percentone	 = "percentone_".$i;
				$cbocomptwo	 = "cbocomptwo_".$i;
				$percenttwo	 = "percenttwo_".$i;
				$cbotype	 = "cbotype_".$i;
				
				$txt_color	 = "hidden_colorID_".$i;
				$txt_color	 = $$txt_color;	 
				if( str_replace("'","",$txt_color)=="" )
				{
					$txt_color_name = "txt_color_".$i;
					$txt_color = return_id( str_replace("'","",$$txt_color_name), $color_library, "lib_color", "id,color_name");
					$color_library[$txt_color]= strtoupper( str_replace("'","",$$txt_color_name) );
				}
				
				$cbo_uom	 = "cbo_uom_".$i;
				$txt_quantity  = "txt_quantity_".$i;
				$txt_rate    = "txt_rate_".$i;
				$txt_amount  = "txt_amount_".$i;
				$txt_inhouse_date  = "txt_inhouse_date_".$i;
				$txt_remarks  = "txt_remarks_".$i;
				if(str_replace("'","",$$txt_inhouse_date)!="" && str_replace("'","",$$txt_inhouse_date)!='0000-00-00')
				{
					if($db_type==0) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'yyyy-mm-dd');
					else if($db_type==2) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'','',-1);
				}
				else
				{ 
					$txt_inhouse_date='';
				}
				
				
				if($$txt_quantity!="" || $$txt_rate!="")
				{
					if($data_array_dtls!="") $data_array_dtls .=",";
				
					$data_array_dtls .="(".$dtlsid.",".$id.",".$$po_breakdown_id.",0,".$$cbocount.",".$$cbocompone.",".$$percentone.",".$$cbocomptwo.",".$$percenttwo.",".$$cbotype.",".$txt_color.",".$$cbo_uom.",".$$txt_quantity.",".$$txt_rate.",".$$txt_amount.",'".$txt_inhouse_date."',".$$txt_remarks.",'".$user_id."','".$pc_date_time."')";
					$dtlsid=$dtlsid+1;
				}
			}
		}
		
		
		//echo "insert into wo_non_order_info_dtls (".$field_array_dtls.") values".$data_array_dtls."";die;
		//echo "insert into wo_non_order_info_mst(".$field_array_mst.") values ".$data_array_mst." ";die;
		$rID=sql_insert("wo_non_order_info_mst",$field_array_mst,$data_array_mst,1);		
		$dtlsrID=sql_insert("wo_non_order_info_dtls",$field_array_dtls,$data_array_dtls,1);
		
		//echo "5**insert into wo_non_order_info_dtls ($field_array_dtls) values".$data_array_dtls;die;
		
		//echo $dtlsrID;die;
		//release lock table
		//check_table_status( $_SESSION['menu_id'],0);$cbo_wo_basis
		//echo "5**$rID ** $dtlsrID";die;
		if($db_type==0)
		{
			if($rID && $dtlsrID)
			{
				mysql_query("COMMIT");  
				echo "0**".$new_wo_number[0]."**".$id."**".$dtlsidform."**".str_replace("'","",$cbo_wo_basis);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			
			if($rID && $dtlsrID)
			{
				oci_commit($con);  
				echo "0**".$new_wo_number[0]."**".$id."**".$dtlsidform."**".str_replace("'","",$cbo_wo_basis);
			}
			else
			{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}	
	else if ($operation==1) // Update Here----------------------------------------------------------
	{
		$con = connect();
		
		if($db_type==0)	{ mysql_query("BEGIN"); }
		//table lock here 
		//if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		
		// master table netry here---------------------------------------
		//$mst_id = return_field_value("id","wo_non_order_info_mst","wo_number=$txt_wo_number");
		$mst_id=str_replace("'","",$update_id);
		if($mst_id!="")
		{
			$field_array_mst="buyer_po*wo_date*supplier_id*attention*buyer_name*style*wo_basis_id*item_category*currency_id*delivery_date*source*pay_mode*do_no*remarks*updated_by*update_date";
			$data_array_mst="".$txt_buyer_po."*".$txt_wo_date."*".$cbo_supplier."*".$txt_attention."*".$txt_buyer_name."*".$txt_style."*".$cbo_wo_basis."*".$cbo_item_category."*".$cbo_currency."*".$txt_delivery_date."*".$cbo_source."*".$cbo_pay_mode."*".$txt_do_no."*".$txt_remarks."*'".$user_id."'*'".$pc_date_time."'";
			//echo $field_array."<br>".$data_array;die;
			//$rID=sql_update("wo_non_order_info_mst",$field_array_mst,$data_array_mst,"id",$mst_id,1);
		}
 		 
 		// details table entry here --------------------------------------
		$total_row = str_replace("'","",$total_row);
		$txt_delete_row = str_replace("'","",$txt_delete_row);
		/*if($txt_delete_row!="")
		{
			$delete_details = execute_query("UPDATE wo_non_order_info_dtls SET status_active=0,is_deleted=1 WHERE id in ($txt_delete_row)",1);
			//$delete_details = sql_multirow_update("wo_non_order_info_dtls","status_active*is_deleted","0*1","id",$txt_delete_row,1);
			//echo "UPDATE wo_non_order_info_dtls SET status_active=0,is_deleted=1 WHERE id in ($txt_delete_row)";
		}*/
		//die;
		
		$wo_basis=str_replace("'","",$cbo_wo_basis);
		if($wo_basis==1)
		{
			$field_array_insert="id, mst_id, requisition_dtls_id, job_id, job_no, buyer_id, style_no, requisition_no, po_breakdown_id,item_id, yarn_count, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, color_name, uom, req_quantity, supplier_order_quantity, rate, amount, yarn_inhouse_date, remarks,inserted_by,insert_date";
			$field_array="supplier_order_quantity*rate*amount*updated_by*update_date";
			
			$data_array=array();
			$update_ID=array();
			$data_array_insert="";
			$dtlsid=return_next_id("id", "wo_non_order_info_dtls", 1);
			$dtlsidform=return_next_id("id", "wo_non_order_info_dtls", 1);
			
			for($i=1;$i<=$total_row;$i++)
			{
				
				$txt_req = "txt_req_".$i;
				$txt_req_dtls_id = "txt_req_dtls_id_".$i;
				$txt_job = "txt_job_".$i;
				$txt_job_id = "txt_job_id_".$i;
				$txt_buyer_id = "txt_buyer_id_".$i;
				$txt_style = "txt_style_".$i;
				
				$po_breakdown_id = "txt_po_brakdown_id_".$i;
				$cbocount	 = "cbocount_".$i;
				$cbocompone	 = "cbocompone_".$i;
				$percentone	 = "percentone_".$i;
				$cbocomptwo	 = "cbocomptwo_".$i;
				$percenttwo	 = "percenttwo_".$i;
				$cbotype	 = "cbotype_".$i;
				
				$txt_color	 = "hidden_colorID_".$i;
				$cbo_uom	 = "cbo_uom_".$i;
				$txt_req_qnty  = "txt_req_qnty_".$i;
				$txt_quantity  = "txt_quantity_".$i;
				$txt_rate    = "txt_rate_".$i;
				$txt_amount  = "txt_amount_".$i;
				$dtls_ID  	 = "txt_row_id_".$i;			
				$dtlsID = str_replace("'","",$$dtls_ID);
				$txt_inhouse_date  = "txt_inhouse_date_".$i;
				$txt_remarks  = "txt_remarks_".$i;
				if(str_replace("'","",$$txt_inhouse_date)!="" && str_replace("'","",$$txt_inhouse_date)!='0000-00-00')
				{
					if($db_type==0) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'yyyy-mm-dd');
					else if($db_type==2) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'','',-1);
				}
				else
				{ 
					$txt_inhouse_date='';
				}
				
				/*$po_breakdown_id = "txt_po_brakdown_id_".$i;
				$cbocount	 = "cbocount_".$i; 
				$cbocompone	 = "cbocompone_".$i;
				$percentone	 = "percentone_".$i;
				$cbocomptwo	 = "cbocomptwo_".$i;
				$percenttwo	 = "percenttwo_".$i;
				$cbotype	 = "cbotype_".$i; 
				$cbo_uom	 = "cbo_uom_".$i;
				$txt_quantity  = "txt_quantity_".$i;
				$txt_rate    = "txt_rate_".$i;
				$txt_amount  = "txt_amount_".$i;
							
				$dtls_ID  	 = "txt_row_id_".$i;			
				$dtlsID = str_replace("'","",$$dtls_ID);*/
				
				if($$txt_quantity!="" || $$txt_rate!="") //check blank row  
				{
					if($dtlsID>0) //update
					{
						$update_ID[]=$dtlsID;
						$data_array[$dtlsID]=explode("*",("".$$txt_quantity."*".$$txt_rate."*".$$txt_amount."*'".$user_id."'*'".$pc_date_time."'"));
					}
					else // new insert
					{
						if($data_array_insert!="") $data_array_insert.=",";
						$data_array_insert.="(".$dtlsid.",".$mst_id.",".$$txt_req_dtls_id.",".$$txt_job_id.",".$$txt_job.",".$$txt_buyer_id.",".$$txt_style.",".$$txt_req.",".$$po_breakdown_id.",0,".$$cbocount.",".$$cbocompone.",".$$percentone.",".$$cbocomptwo.",".$$percenttwo.",".$$cbotype.",".$$txt_color.",".$$cbo_uom.",".$$txt_req_qnty.",".$$txt_quantity.",".$$txt_rate.",".$$txt_amount.",'".$txt_inhouse_date."',".$$txt_remarks.",'".$user_id."','".$pc_date_time."')";
						$dtlsid=$dtlsid+1;
					}			
				}//end if cond
			}
		}
		else
		{
			$field_array_insert="id, mst_id, po_breakdown_id,item_id, yarn_count, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, color_name, uom, supplier_order_quantity, rate, amount, yarn_inhouse_date, remarks,inserted_by,insert_date";
			$field_array="po_breakdown_id*item_id*yarn_count*yarn_comp_type1st*yarn_comp_percent1st*yarn_comp_type2nd*yarn_comp_percent2nd*yarn_type*color_name*uom*supplier_order_quantity*rate*amount*inserted_by*insert_date";
			
			$data_array=array();
			$update_ID=array();
			$data_array_insert="";
			$dtlsid=return_next_id("id", "wo_non_order_info_dtls", 1);
			$dtlsidform=return_next_id("id", "wo_non_order_info_dtls", 1);
			
			for($i=1;$i<=$total_row;$i++)
			{
				$po_breakdown_id = "txt_po_brakdown_id_".$i;
				$cbocount	 = "cbocount_".$i; 
				$cbocompone	 = "cbocompone_".$i;
				$percentone	 = "percentone_".$i;
				$cbocomptwo	 = "cbocomptwo_".$i;
				$percenttwo	 = "percenttwo_".$i;
				$cbotype	 = "cbotype_".$i; 
				$cbo_uom	 = "cbo_uom_".$i;
				$txt_quantity  = "txt_quantity_".$i;
				$txt_rate    = "txt_rate_".$i;
				$txt_amount  = "txt_amount_".$i;
							
				$dtls_ID  	 = "txt_row_id_".$i;			
				$dtlsID = str_replace("'","",$$dtls_ID);
				$txt_inhouse_date  = "txt_inhouse_date_".$i;
				$txt_remarks  = "txt_remarks_".$i;
				if(str_replace("'","",$$txt_inhouse_date)!="" && str_replace("'","",$$txt_inhouse_date)!='0000-00-00')
				{
					if($db_type==0) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'yyyy-mm-dd');
					else if($db_type==2) $txt_inhouse_date=change_date_format(str_replace("'","",$$txt_inhouse_date),'','',-1);
				}
				else
				{ 
					$txt_inhouse_date='';
				}
				
				
				if($$txt_quantity!="" || $$txt_rate!="") //check blank row  
				{
					$txt_color	 = "hidden_colorID_".$i;
					$txt_color	 = $$txt_color;	 
					if( str_replace("'","",$txt_color)=="" )
					{
						$txt_color_name = "txt_color_".$i;
						$txt_color = return_id( str_replace("'","",$$txt_color_name), $color_library, "lib_color", "id,color_name");
						$color_library[$txt_color]= strtoupper( str_replace("'","",$$txt_color_name) );
					}
								
					if($dtlsID>0) //update
					{
						$update_ID[]=$dtlsID;
						$data_array[$dtlsID]=explode("*",("".$$po_breakdown_id."*0*".$$cbocount."*".$$cbocompone."*".$$percentone."*".$$cbocomptwo."*".$$percenttwo."*".$$cbotype."*".$txt_color."*".$$cbo_uom."*".$$txt_quantity."*".$$txt_rate."*".$$txt_amount."*'".$user_id."'*'".$pc_date_time."'"));
					}
					else // new insert
					{
						if($data_array_insert!="") $data_array_insert.=",";
						$data_array_insert.="(".$dtlsid.",".$mst_id.",".$$po_breakdown_id.",0,".$$cbocount.",".$$cbocompone.",".$$percentone.",".$$cbocomptwo.",".$$percenttwo.",".$$cbotype.",".$txt_color.",".$$cbo_uom.",".$$txt_quantity.",".$$txt_rate.",".$$txt_amount.",'".$txt_inhouse_date."',".$$txt_remarks.",'".$user_id."','".$pc_date_time."')";
						$dtlsid=$dtlsid+1;
					}			
				}//end if cond
			}
		}
		
		//print_r($data_array);die;
		//echo "insert into wo_non_order_info_dtls( ".$field_array_insert.") values ".$data_array_insert."";die;
		$rID=$delete_details=$dtlsrIDI=$dtlsrID=true;
		if($mst_id!="")
		{
			$rID=sql_update("wo_non_order_info_mst",$field_array_mst,$data_array_mst,"id",$mst_id,1);
		}	
		if($txt_delete_row!="")
		{
			$field_array_dtls_del="updated_by*update_date*status_active*is_deleted";
			$data_array_dtls_del="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*'0'*'1'";
			$delete_details=sql_multirow_update("wo_non_order_info_dtls",$field_array_dtls_del,$data_array_dtls_del,"id",$txt_delete_row,1);
			//$delete_details = execute_query("UPDATE wo_non_order_info_dtls SET status_active=0,is_deleted=1 WHERE id in ($txt_delete_row)",1);
		}
		if($data_array_insert!="")
		{		
			$dtlsrIDI=sql_insert("wo_non_order_info_dtls",$field_array_insert,$data_array_insert,1);
		}
		if(count($update_ID)>0)
		{
			// bulk_update_sql_statement( $table, $id_column, $update_column, $data_values, $id_count )
			$dtlsrID=execute_query(bulk_update_sql_statement("wo_non_order_info_dtls","id",$field_array,$data_array,$update_ID),1);
		}
		//echo $dtlsrID;die;
		//release lock table
		//check_table_status( $_SESSION['menu_id'],0);
		//echo $rID."=".$delete_details."=".$dtlsrIDI."=".$dtlsrID;die;
		if($db_type==0)
		{
			if($rID && $dtlsrIDI && $dtlsrID && $delete_details)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'","",$txt_wo_number)."**".str_replace("'","",$update_id)."**".$dtlsidform."**".str_replace("'","",$cbo_wo_basis);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $dtlsrIDI && $dtlsrID && $delete_details)
			{
				oci_commit($con);  
				echo "1**".str_replace("'","",$txt_wo_number)."**".str_replace("'","",$update_id)."**".$dtlsidform."**".str_replace("'","",$cbo_wo_basis);
			}
			else
			{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
 	}
	else if ($operation==2) // Delete Here----------------------------------------------------------
	{
		/*$con = connect(); 
		if($db_type==0)	{ mysql_query("BEGIN"); }
		// master table delete here---------------------------------------
		$mst_id = return_field_value("id","wo_non_order_info_mst","wo_number like $txt_wo_number");	
		if($mst_id=="" || $mst_id==0){ echo "15**0"; die;}
 		$rID = sql_update("wo_non_order_info_mst",'status_active*is_deleted','0*1',"id",$mst_id,1);
		$dtlsrID = sql_update("wo_non_order_info_dtls",'status_active*is_deleted','0*1',"mst_id",$mst_id,1);
		if($db_type==0 )
		{
			if($rID && $dtlsrID)
			{
				mysql_query("COMMIT");  
				echo "2**";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if($rID && $dtlsrID)
			{
				oci_commit($con);   
				echo "2**";
			}
			else
			{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;*/
	}
}

if($action=="wo_popup")
{
	extract($_REQUEST); 
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	?>
	<script>
		$(document).ready(function(e) {
            $("#txt_search_common").focus();
        });
		function search_populate(str)
		{
			//alert(str); 
			if(str==1) // wo number
			{		
				document.getElementById('search_by_th_up').innerHTML="Enter WO Number";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:140px " class="text_boxes" id="txt_search_common"	value=""  />';		 
			}
			else if(str==2) // supplier
			{
				var supplier_name = '<option value="0">--- Select ---</option>';
				<? 
				$supplier_arr=return_library_array( "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and b.party_type=2 order by supplier_name",'id','supplier_name');
				foreach($supplier_arr as $key=>$val)
				{
					echo "supplier_name += '<option value=\"$key\">".($val)."</option>';";
				} 
				?>
				document.getElementById('search_by_th_up').innerHTML="Select Supplier Name";
				document.getElementById('search_by_td').innerHTML='<select	name="txt_search_common" style="width:150px " class="combo_boxes" id="txt_search_common">'+ supplier_name +'</select>';
			}	
		}
			
		function js_set_value(wo_number)
		{
			$("#hidden_wo_number").val(wo_number);	
			parent.emailwindow.hide();
		}
			
    </script>
    </head>
    <body>
    <div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="800" cellspacing="0" cellpadding="0" class="rpt_table" align="center">
            <tr>
                <td align="center" width="100%">
                    <table  cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
                         <thead>
                            <th width="100">Item Category</th>
                            <th width="130">Search By</th>
                            <th width="150" align="center" id="search_by_th_up">Enter Order Number</th>
                            <th width="200">WO Date Range</th>
                            <th width="80"><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>
                        </thead>
                        <tr>
                            <td width="100"> 
                            <?
                                echo create_drop_down( "cboitem_category", 100, $item_category,"", 1, "-- Select --", $itemCategory, "",1);
                            ?> 
                            </td>
                            <td width="130">  
                            <? 
                            $searchby_arr=array(1=>"WO Number",2=>"Supplier");
                            echo create_drop_down( "txt_search_by", 130, $searchby_arr,"", 0, "-- Select Sample --", $selected, "search_populate(this.value)",0 );
                            ?>
                            </td>
                            <td width="150" align="center" id="search_by_td">				
                                <input type="text" style="width:140px" class="text_boxes"  name="txt_search_common" id="txt_search_common" onKeyDown="if (event.keyCode == 13) document.getElementById('btn_show').click()" />			
                            </td>
                            <td align="center">
                                <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"> To
                                <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
                            </td> 
                            <td align="center">
                                <input type="button" name="btn_show" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cboitem_category').value+'_'+document.getElementById('txt_search_by').value+'_'+document.getElementById('txt_search_common').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>+'_'+<? echo $garments_nature; ?>, 'create_wo_search_list_view', 'search_div', 'yarn_work_order_controller', 'setFilterGrid(\'list_view\',-1)');$('#selected_id').val('')" style="width:100px;" />
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td  align="center" height="40" valign="middle">
                    <? echo load_month_buttons(1);  ?>
                    <input type="hidden" id="hidden_wo_number" name="hidden_wo_number" value="" />
                </td>
            </tr>
            <tr>
                <td align="center" valign="top" id="search_div"></td>
            </tr>
        </table> 
    </form>
    </div>
    </body>           
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </html>
    <?
	exit();
}

if($action=="create_wo_search_list_view")
{
 	extract($_REQUEST); 
	$ex_data = explode("_",$data);
	$itemCategory = $ex_data[0];
	$txt_search_by = $ex_data[1];
	$txt_search_common = $ex_data[2];
	$txt_date_from = $ex_data[3];
	$txt_date_to = $ex_data[4];
	$company = $ex_data[5];
 	$garments_nature = $ex_data[6];
				
	$sql_cond="";
	if(trim($itemCategory)!="") $sql_cond .= " and item_category='$itemCategory'";
	if(trim($txt_search_common)!="")
	{
		if(trim($txt_search_by)==1)
			$sql_cond .= " and wo_number like '%".trim($txt_search_common)."'";
		else if(trim($txt_search_by)==2)
			$sql_cond .= " and supplier_id=trim('$txt_search_common')";		
 	}
	//print $company; $txt_pay_date=date("j-M-Y",strtotime($txt_pay_date));
	if($txt_date_from!="" && $txt_date_to!="") 
	{
		if($db_type==2) 
		{
			$sql_cond .= " and wo_date between '".change_date_format(trim($txt_date_from),'','',1)."' and '".change_date_format(trim($txt_date_to),'','',1)."'";
		}
		else
		{
			$sql_cond.= " and wo_date between '".change_date_format(trim($txt_date_from),"yyyy-mm-dd","-")."' and '".change_date_format(trim($txt_date_to),"yyyy-mm-dd","-")."'";	
		}
	}
	if(trim($company)!="") $sql_cond .= " and company_name='$company'";
		
 	$sql = "select id, wo_number_prefix_num, wo_number, company_name, buyer_po, wo_date,supplier_id,attention,wo_basis_id,item_category,currency_id,delivery_date,source,pay_mode
			from wo_non_order_info_mst where status_active=1 and is_deleted=0 $sql_cond order by id"; //and garments_nature=$garments_nature
	//echo $sql;die;
	$result = sql_select($sql);
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
 	
	$arr=array(0=>$company_arr,3=>$pay_mode,4=>$supplier_arr,5=>$wo_basis,6=>$source);
	echo  create_list_view("list_view", "Company, WO Number, WO Date, Pay Mode, Supplier, WO Basis, Source", "150,100,100,100,150,100,100","900","250",0, $sql, "js_set_value", "wo_number,id,wo_basis_id", "", 1, "company_name,0,0,pay_mode,supplier_id,wo_basis_id,source", $arr , "company_name,wo_number_prefix_num,wo_date,pay_mode,supplier_id,wo_basis_id,source", "","",'0,0,3,0,0,0,0,0');
 	exit();	
}

if($action=="populate_data_from_search_popup")
{

	
	
	$sql = "select id, wo_number, company_name, buyer_po, wo_date, supplier_id, attention, buyer_name, style, wo_basis_id, item_category, currency_id, delivery_date, source, pay_mode, is_approved, do_no, remarks
			from  wo_non_order_info_mst where id='$data'";  
	//echo $sql;die;
	$result = sql_select($sql);
	foreach($result as $resultRow)
	{
		echo "$('#cbo_company_name').val('".$resultRow[csf("company_name")]."');\n";
		echo "$('#cbo_company_name').val('".$resultRow[csf("company_name")]."');\n";
		echo "$('#cbo_company_name').attr('disabled',true);\n";
		echo "$('#update_id').val('".$resultRow[csf("id")]."');\n";
		echo "$('#cbo_item_category').val('".$resultRow[csf("item_category")]."');\n";
		echo "$('#cbo_supplier').val('".$resultRow[csf("supplier_id")]."');\n";
		echo "$('#txt_wo_date').val('".change_date_format($resultRow[csf("wo_date")])."');\n";
		echo "$('#cbo_currency').val('".$resultRow[csf("currency_id")]."');\n";
		echo "$('#cbo_wo_basis').val('".$resultRow[csf("wo_basis_id")]."');\n";
		echo "$('#cbo_wo_basis').attr('disabled',true);\n";
		echo "$('#cbo_pay_mode').val('".$resultRow[csf("pay_mode")]."');\n";
		echo "$('#cbo_source').val('".$resultRow[csf("source")]."');\n";
		echo "$('#txt_delivery_date').val('".change_date_format($resultRow[csf("delivery_date")])."');\n";
		echo "$('#txt_attention').val('".$resultRow[csf("attention")]."');\n";
		echo "$('#txt_buyer_name').val('".$resultRow[csf("buyer_name")]."');\n";
		echo "$('#txt_style').val('".$resultRow[csf("style")]."');\n";
		echo "$('#txt_buyer_po').val('".$resultRow[csf("buyer_po")]."');\n";
		echo "$('#txt_do_no').val('".$resultRow[csf("do_no")]."');\n";
		echo "$('#txt_remarks').val('".$resultRow[csf("remarks")]."');\n";
		
		if($resultRow[csf("wo_basis_id")]==3 && $resultRow[csf("buyer_po")]!="")
		{
			$sqlResult = sql_select("select job_no_mst, po_number from wo_po_break_down where id in (".$resultRow[csf("buyer_po")].")");
			$jobNumber=""; $poNumber=""; $i=0;
			foreach($sqlResult as $res)
			{
				if($i>0)
				{
					$poNumber .= ",";
					$jobNumber .= ",";
				}
				$poNumber .= $res[csf("po_number")];
				$jobNumber .= $res[csf("job_no_mst")];
				$i=1;
			}
		}
		if($resultRow[csf("wo_basis_id")]==1)
		{
			if($db_type==0)
			{
				$sql_req=sql_select("select a.mst_id as wo_mst_id, group_concat(a.requisition_no) as req_all, group_concat(a.requisition_dtls_id) as requisition_dtls_id, group_concat(b.mst_id) as req_mst_id from  wo_non_order_info_dtls a, inv_purchase_requisition_dtls b where a.requisition_dtls_id=b.id and a.mst_id='".$resultRow[csf('id')]."' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0  group by  a.mst_id");
				
				
			}
			else if($db_type==2)
			{
				$sql_req=sql_select("select a.mst_id as wo_mst_id, LISTAGG(CAST(a.requisition_no AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.requisition_no) as req_all, LISTAGG(CAST(a.requisition_dtls_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.requisition_dtls_id) as requisition_dtls_id, LISTAGG(CAST(b.mst_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.mst_id)  as req_mst_id from  wo_non_order_info_dtls a, inv_purchase_requisition_dtls b where a.requisition_dtls_id=b.id and a.mst_id='".$resultRow[csf('id')]."' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by  a.mst_id");
				
			}
			
			echo "$('#txt_requisition').val('".$sql_req[0][csf("req_all")]."');\n";
			echo "$('#txt_req_id').val('".$sql_req[0][csf("req_mst_id")]."');\n";
			echo "$('#txt_req_dtls_id').val('".$sql_req[0][csf("requisition_dtls_id")]."');\n";
			
		}
		
		echo "$('#txt_buyer_po_no').val('".$poNumber."');\n";
		echo "$('#txt_job_selected').val('".$jobNumber."');\n";		
		
		
		echo "fn_disable_enable('".$resultRow[csf("wo_basis_id")]."');\n";
		
		echo "document.getElementById('is_approved').value = '".$resultRow[csf("is_approved")]."';\n";
		
		if($resultRow[csf("is_approved")]==1)
		{
			echo "$('#approved').text('Approved');\n"; 
		}
		else
		{
			echo "$('#approved').text('');\n";
		}
		echo "set_multiselect('txt_buyer_name','0','1','".$resultRow[csf('buyer_name')]."','0');\n";
	}
	exit();
}

if($action=="show_dtls_listview_update")
{
	$data=explode("****",$data);
	if($data[1]==1)
	{
		$yarn_count_arr=return_library_array("select id,yarn_count from lib_yarn_count",'id','yarn_count');
		$buyer_short_name_arr=return_library_array("select id,short_name from lib_buyer",'id','short_name');
		$color_arr=return_library_array( "select id, color_name from  lib_color", "id", "color_name");
		
		$sql = "select b.id, a.wo_basis_id, b.requisition_dtls_id, b.requisition_no, b.job_id, b.job_no, b.buyer_id, b.style_no, b.yarn_count, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_type, b.color_name, b.req_quantity, b.supplier_order_quantity, b.uom, b.rate, b.amount, b.yarn_inhouse_date, b.remarks
				from 
					wo_non_order_info_mst a, wo_non_order_info_dtls b
				where
					a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.id=$data[0] and a.id=b.mst_id";	
		$result=sql_select($sql);
		 
		?>
		<div style="width:1150px;" align="left">
		<table cellspacing="0" width="1150" class="rpt_table" id="tbl_details" border="1" rules="all" >
			<thead>
				<tr>
					<th width="40">Req. No</th>
					<th width="100">Job No</th>
					<th width="50">Buyer</th>
					<th width="80">Style</th>
					<th width="70">Yarn Color</th>
					<th width="60">Count</th>
					<th width="100">Composition</th>
					<th width="25">%</th>
					<th width="70">Yarn Type</th>
					<th width="40">UOM</th>
					<th width="60">Req. Qnty</th>
					<th width="60">WO. Qnty</th>
					<th width="50">Rate</th>
					<th width="80">Value</th>
					<th width="65">Yarn Inhouse Date</th>
                    <th width="80">Remarks</th>
					<th>Act.</th>
				</tr>    
			</thead>
			<tbody>
			<?
			$i=1;
			foreach($result as $row)
			{
				if($row[csf('yarn_inhouse_date')]!="" && $row[csf('yarn_inhouse_date')]!="0000-00-00") $inhouse_date=change_date_format($row[csf('yarn_inhouse_date')]); else $inhouse_date="&nbsp;";
				$req_no_ref=explode('-',$row[csf("requisition_no")]);
				$req_no=$req_no_ref[3]*1;
				?>		
				<tr class="general" id="<? echo $i;?>">
                    <td>
                    <input type="hidden" name="txt_req_<? echo $i;?>" id="txt_req_<? echo $i;?>" class="text_boxes" style="width:30px" value="<? echo $row[csf("requisition_no")];?>" disabled readonly />
                    <input type="text" name="txt_req_<? echo $i;?>" id="txt_req_<? echo $i;?>" class="text_boxes" style="width:30px" value="<? echo $req_no;?>" disabled readonly />
                    <input type="hidden" name="txt_req_dtls_id_<? echo $i;?>" id="txt_req_dtls_id_<? echo $i;?>" class="text_boxes"  value="<? echo $row[csf("requisition_dtls_id")];?>" disabled readonly />
                    <input type="hidden" name="txt_po_<? echo $i;?>" id="txt_po_<? echo $i;?>" class="text_boxes"  value="" disabled readonly />
                    <input type="hidden" name="txt_po_brakdown_id_<? echo $i;?>" id="txt_po_brakdown_id_<? echo $i;?>" value="" disabled readonly />
                    <input type="hidden" name="txt_row_id_<? echo $i;?>" id="txt_row_id_<? echo $i;?>" value="<? echo $row[csf("id")]; ?>" />
                    </td>
                    <td>
                    <input type="text" name="txt_job_<? echo $i;?>" id="txt_job_<? echo $i;?>" class="text_boxes" style="width:90px" value="<? echo $row[csf("job_no")];?>" disabled readonly />
                    <input type="hidden" name="txt_job_id_<? echo $i;?>" id="txt_job_id_<? echo $i;?>" class="text_boxes" value="<? echo $row[csf("job_id")];?>" disabled readonly />
                    </td>
                    <td >
                    <input type="text" name="txt_buyer_<? echo $i;?>" id="txt_buyer_<? echo $i;?>" class="text_boxes" style="width:50px" value="<? echo $buyer_short_name_arr[$row[csf("buyer_id")]];?>" readonly disabled/>
                    <input type="hidden" name="txt_buyer_id_<? echo $i;?>" id="txt_buyer_id_<? echo $i;?>" value="<? echo $row[csf("buyer_id")];?>" disabled  />
                    </td>
                    <td >
                    <input type="text" name="txt_style_<? echo $i;?>" id="txt_style_<? echo $i;?>" class="text_boxes" style="width:75px" value="<? echo $row[csf("style_no")];?>" readonly disabled />
                    </td>
                    <td >
                    <input type="text" name="txt_color_<? echo $i;?>" id="txt_color_<? echo $i;?>" class="text_boxes" style="width:70px" value="<? echo $color_arr[$row[csf("color_name")]];?>" readonly disabled />
                    <input type="hidden" name="hidden_colorID_<? echo $i;?>" id="hidden_colorID_<? echo $i;?>" value="<? echo $row[csf("color_name")];?>" disabled  />
                    </td>
                    <td >
                    <?
                    echo create_drop_down( "cbocount_".$i, 50, $yarn_count_arr,"", 1, "Select", $row[csf("yarn_count")], "",1 );
                    ?>
                    </td>
                    <td><?  echo create_drop_down( "cbocompone_".$i, 90, $composition,"", 1, "-- Select --", $row[csf("yarn_comp_type1st")], "",1,"" ); ?></td>
                    <td ><input type="text" id="percentone_<? echo $i; ?>"  name="percentone_<? echo $i; ?>" class="text_boxes_numeric" style="width:20px" value="<? echo $row[csf("yarn_comp_percent1st")];  ?>" disabled  /></td>
                    
                    <td  style="display:none"><?  echo create_drop_down( "cbocomptwo_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("copm_two_id")], "control_composition($i,this.id,'percent_two')",1,"" ); ?></td>
                    
                    <td>
                    <?
                    echo create_drop_down( "cbotype_".$i, 70, $yarn_type,"", 1, "Select", $row[csf("yarn_type")], "",1 );
                    ?> 
                    </td>
                    <td  style="display:none"><input type="text" id="percenttwo_<? echo $i; ?>"  name="percenttwo_<? echo $i; ?>" class="text_boxes_numeric" style="width:30px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_two')" value="<? echo $row[csf("percent_two")];  ?>" disabled /></td>
                    <td>
                    <?
                    echo create_drop_down( "cbo_uom_".$i, 40, $unit_of_measurement,"", 1, "Select", $row[csf("uom")], "",1 ); 
                    ?> 
                    </td> 
                    <td > <input type="text" name="txt_req_qnty_<? echo $i;?>" id="txt_req_qnty_<? echo $i;?>"  class="text_boxes_numeric" style="width:60px;" value="<? echo number_format($row[csf("req_quantity")],2,".","");?>" readonly disabled /></td>
                    <td>
                    <input type="text" name="txt_quantity_<? echo $i;?>" id="txt_quantity_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric" style="width:60px;" value="<? echo number_format($row[csf("supplier_order_quantity")],2,".","");?>" />
                    </td>
                    <td >
                    <input type="text" name="txt_rate_<? echo $i;?>" id="txt_rate_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric"  style="width:50px;" value="<? echo number_format($row[csf('rate')],4,".","");?>" />
                    </td>
                    <td>
                    <input type="text" name="txt_amount_<? echo $i;?>" id="txt_amount_<? echo $i;?>" class="text_boxes_numeric" style="width:75px;" value="<? echo number_format($row[csf("amount")],2,".","");?>" readonly />
                    </td>
                    <td>
                    <input type="text" name="txt_inhouse_date_<? echo $i;?>" id="txt_inhouse_date_<? echo $i;?>" class="datepicker" style="width:60px;" value="<?  echo $inhouse_date; ?>" readonly disabled />
                    </td>
                    <td>
                    <input type="text" name="txt_remarks_<? echo $i;?>" id="txt_remarks_<? echo $i;?>" class="text_boxes" style="width:75px;" value="<?  echo $row[csf("remarks")]; ?>" readonly disabled />
                    </td>
                    <td>
                    <input type="button" id="decreaserow_<? echo $i;?>" style="width:25px" class="formbuttonplasminus" value="-" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'decrease');" />
                    </td> 
				</tr>
				<? 
				$i++;
				$total_req_qnty+=$row[csf("req_quantity")];
				$total_wo_qnty+=$row[csf("supplier_order_quantity")];
				$total_wo_value+=$row[csf("amount")];
			} 
			?>
			</tbody>
            <tfoot>
            	<th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>Total</th>
                <th colspan="2"><? echo number_format($total_req_qnty,2); ?></th>
                <th><? echo number_format($total_wo_qnty,2); ?></th>
                <th colspan="2"><? echo number_format($total_wo_value,2); ?></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tfoot>
		</table>
		<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
		</div>
        <?
	}
	else
	{
		$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
		$sql = "select b.id, a.wo_basis_id, b.po_breakdown_id, b.requisition_no, b.item_id,b.yarn_count, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_comp_type2nd, b.yarn_comp_percent2nd, b.yarn_type, b.color_name, b.req_quantity, b.supplier_order_quantity, b.uom, b.rate, b.amount, b.yarn_inhouse_date, b.remarks, c.po_number
				from 
					wo_non_order_info_mst a, wo_non_order_info_dtls b left join wo_po_break_down c on b.po_breakdown_id=c.id
				where
					a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.id=$data[0] and a.id=b.mst_id";	
					
					//echo $sql;			   
		//echo $sql;die; //b.item_category,
		$result = sql_select($sql);
		$totalQnty=$totalValue=0;
		$i=1;
		foreach($result as $row)
		{
			$totalQnty += $row[csf("supplier_order_quantity")];
			$totalValue += $row[csf("amount")];
			if($row[csf('yarn_inhouse_date')]!="" && $row[csf('yarn_inhouse_date')]!="0000-00-00") $inhouse_date=change_date_format($row[csf('yarn_inhouse_date')]); else $inhouse_date="&nbsp;";
			$req_no_ref=explode('-',$row[csf("requisition_no")]);
			$req_no=$req_no_ref[3]*1;
			if($i==1)
			{
				
			  ?>
				<div style="width:1150px;">
					<table cellspacing="0" width="100%" class="rpt_table" id="tbl_details" border="1" rules="all" >
						<thead>
							<tr>
								<? if($row[csf("wo_basis_id")]==3 ){?>
								<th>PO Number</th>
								<? } ?>
								<th>Color</th>
								<th>Count</th>
								<th>Comp 1</th>
								<th>%</th>
								<th style="display:none">Comp 2</th>
								<th style="display:none">%</th>
								<th>Yarn Type</th>
								<th>UOM</th>
								<th>Quantity</th>
								<th>Rate</th>
								<th>Value</th>
                                <th >Yarn Inhouse Date</th>
                                <th >Remarks</th>
								<th>Action</th>
							</tr>    
						</thead>
			 <? } ?>        
						<tr class="general" id="<? echo $i;?>">
							
							 <!-- This is for buyer po selected in WO Basis -->
							<? if($row[csf("wo_basis_id")]==3)
							{
								echo "<td width=\"130\">";
								$disble="disabled";
								$disble_combo="1";
							}
							else 
							{
								$disble="";
								$disble_combo="0";
							}
							?>
								<input type="<? if($row[csf("wo_basis_id")]==3)echo 'text'; else echo 'hidden';?>" name="txt_po_<? echo $i;?>" id="txt_po_<? echo $i;?>" class="text_boxes" style="width:130px" value="<? echo $row[csf("po_number")]; ?>" disabled readonly />
								<input type="hidden" name="txt_po_brakdown_id_<? echo $i;?>" id="txt_po_brakdown_id_<? echo $i;?>" value="<? echo $row[csf("po_breakdown_id")]; ?>" disabled readonly />
								<input type="hidden" name="txt_row_id_<? echo $i;?>" id="txt_row_id_<? echo $i;?>" value="<? echo $row[csf("id")]; ?>" disabled />
							<? if($row[csf("wo_basis_id")]==3){
							echo "</td>";
							} ?>
							 <!-- This is for buyer po selected in WO Basis END -->
							 <td width="80">
								<input type="text" name="txt_color_<? echo $i;?>" id="txt_color_<? echo $i;?>" class="text_boxes" onKeyPress="colorName(<? echo $i;?>)" onKeyUp="fn_copy_color(<? echo $i;?>)" style="width:80px" value="<? echo $color_arr[$row[csf("color_name")]]; ?>" />
								<input type="hidden" id="hidden_colorID_<? echo $i;?>" value="<? echo $row[csf("color_name")]; ?>" disabled  />
							</td>
							<td width="100">
								<?
									echo create_drop_down( "cbocount_".$i, 100, "select id,yarn_count from lib_yarn_count where is_deleted = 0 AND status_active = 1 ORDER BY yarn_count ASC","id,yarn_count", 1, "Select", $row[csf("yarn_count")], "",$disble_combo );
								?>
							</td>
							<td width="200">
								<?  echo create_drop_down( "cbocompone_".$i, 180, $composition,"", 1, "-- Select --", $row[csf("yarn_comp_type1st")], "",$disble_combo,"" ); ?></td>
							<td width="40"><input type="text" id="percentone_<? echo $i; ?>"  name="percentone_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_one')" value="<? echo $row[csf("yarn_comp_percent1st")];  ?>" <? echo $disble; ?>  /></td>
							<td width="100" style="display:none"><?  echo create_drop_down( "cbocomptwo_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("yarn_comp_type2nd")], "control_composition($i,this.id,'percent_two')",$disble_combo,"",0 ); ?></td>
							<td width="40" style="display:none"><input type="text" id="percenttwo_<? echo $i; ?>"  name="percenttwo_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" onChange="control_composition(<? echo $i; ?>,this.id,'percent_two')" value="<? echo $row[csf("yarn_comp_percent2nd")];  ?>"  <? echo $disble; ?> /></td>
							<td width="100">
								<?
									echo create_drop_down( "cbotype_".$i, 100, $yarn_type,"", 1, "Select", $row[csf("yarn_type")], "",$disble_combo );
								?> 
							</td> 
							<td width="50">
								<?
									echo create_drop_down( "cbo_uom_".$i, 70, $unit_of_measurement,"", 1, "Select", $row[csf("uom")], "",1 );
								?>      
							</td> 
							<td width="50">
								<input type="text" name="txt_quantity_<? echo $i;?>" id="txt_quantity_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric" style="width:50px;" value="<? echo $row[csf("supplier_order_quantity")];?>" />
							</td>
							<td width="40">
								<input type="text" name="txt_rate_<? echo $i;?>" id="txt_rate_<? echo $i;?>" onKeyUp="calculate_yarn_consumption_ratio(<? echo $i;?>)"  class="text_boxes_numeric"  style="width:40px;" value="<? echo $row[csf("rate")];?>"  />
							</td>
							<td width="80">
								<input type="text" name="txt_amount_<? echo $i;?>" id="txt_amount_<? echo $i;?>" class="text_boxes_numeric" style="width:80px;" value="<? echo $row[csf("amount")];?>"  readonly  />
							</td>
                            <td width="70">
                            <input type="text" name="txt_inhouse_date_<? echo $i;?>" id="txt_inhouse_date_<? echo $i;?>" class="datepicker" style="width:60px;" value="<?  echo $inhouse_date; ?>" readonly disabled />
                            </td>
                            <td width="80">
                            <input type="text" name="txt_remarks_<? echo $i;?>" id="txt_remarks_<? echo $i;?>" class="text_boxes" style="width:75px;" value="<?  echo $row[csf("remarks")]; ?>" readonly disabled />
                            </td>						                      
							<td width="80">
							 <? if($row[csf("wo_basis_id")]!=3){?>
								 <input type="button" id="increaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'increase');" />
							 <? } ?>    
								 <input type="button" id="decreaserow_<? echo $i;?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_inc_decr_row(<? echo $i;?>,'decrease');" />
							</td>                         
						</tr>
						<?
					$i++;
				}
				?>
				<tfoot>
					<? if($row[csf("wo_basis_id")]==3 ) $col_span=7; else $col_span=6; ?>
					<tr>
						<th colspan="<? echo $col_span; ?>" align="right">Sum</th>
						<th align="right" id="tot_qnty"><? echo $totalQnty; ?></th>
						<th></th>
						<th align="right" id="tot_value"><? echo $totalValue; ?></th>
						<th></th>
                        <th></th>
                        <th></th>
					</tr>
				</tfoot>
			</table>
            </div>
		<?
	}
	exit();
}

if($action=="previous_dtls_id")
{
	// LISTAGG(b.po_breakdown_id, ',') WITHIN GROUP (ORDER BY po_breakdown_id)
	if($db_type==0)
	{
		$previous_dtls_id=return_field_value("$group_concat(id)","wo_non_order_info_dtls","mst_id='".trim($data)."' and status_active=1 and is_deleted=0");
	}
	else
	{
		$previous_dtls_id=return_field_value("LISTAGG(CAST(id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY id) as id","wo_non_order_info_dtls","mst_id='".trim($data)."' and status_active=1 and is_deleted=0","id");
	}
	echo $previous_dtls_id;
	exit();	
}


if ($action=="yarn_work_order_print")
{
    extract($_REQUEST);
	$data=explode('*',$data);
	echo load_html_head_contents($data[2],"../../", 1, 1, $unicode,'',''); 
	//print_r ($data);
	/*if($db_type==0)
	{
		$sql=" select a.id, a.wo_number, a.supplier_id, a.wo_date, a.wo_basis_id, a.delivery_date, a.source, a.attention, a.terms_and_condition, $group_concat(b.po_breakdown_id) as po_breakdown, a.buyer_name, a.style, a.do_no, a.remarks  from wo_non_order_info_mst a, wo_non_order_info_dtls b where a.id=b.mst_id and a.id= '$data[1]' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id";
	}
	// LISTAGG(b.po_breakdown_id, ',') WITHIN GROUP (ORDER BY po_breakdown_id)
	else
	{
		$sql=" select a.id, a.wo_number, a.supplier_id, a.wo_date, a.wo_basis_id, a.delivery_date, a.source, a.attention, a.terms_and_condition, LISTAGG(CAST (b.po_breakdown_id as varchar(4000) ), ',')  WITHIN GROUP (ORDER BY b.po_breakdown_id) as po_breakdown, a.buyer_name, a.style, a.do_no, a.remarks from wo_non_order_info_mst a, wo_non_order_info_dtls b where a.id=b.mst_id and a.id= $data[1] and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.wo_number, a.supplier_id, a.wo_date, a.wo_basis_id, a.delivery_date, a.source, a.attention, a.terms_and_condition, a.buyer_name, a.style, a.do_no, a.remarks";
	}*/
	
	
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$location=return_field_value("location_name","lib_location","id=$data[0]" );
	$address=return_field_value("address","lib_location","id=$data[0]");
	$lib_country_arr=return_library_array( "select id,country_name from lib_country","id", "country_name"  );
	$item_name_arr=return_library_array("select id,item_name from lib_item_group", "id","item_name");
	$supplier_name_library = return_library_array('SELECT id,supplier_name FROM lib_supplier','id','supplier_name');
	$lib_terms_condition=return_library_array( "select id, terms from lib_terms_condition",'id','terms');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
 	$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
	
	
	$sql_data = sql_select("SELECT id, wo_number_prefix_num, wo_number, buyer_po, requisition_no, delivery_place, wo_date, currency_id, supplier_id, attention, buyer_name, style, wo_basis_id, item_category, delivery_date, source, pay_mode, remarks,do_no  FROM  wo_non_order_info_mst WHERE id = $data[1]");
	foreach($sql_data as $row)
	{
		$work_order_no=$row[csf("wo_number")];
		$item_category_id=$row[csf("item_category")];
		$supplier_id=$row[csf("supplier_id")];
		$work_order_date=$row[csf("wo_date")];
		$currency_id=$row[csf("currency_id")];
		$buyer_name=$row[csf("buyer_name")];
		$style=$row[csf("style")];
		$wo_basis_id=$row[csf("wo_basis_id")];
		$pay_mode_id=$row[csf("pay_mode")];
		$source=$row[csf("source")];
		$delivery_date=$row[csf("delivery_date")];
		$attention=$row[csf("attention")];
		$requisition_no=$row[csf("requisition_no")];
		$delivery_place=$row[csf("delivery_place")];
		$do_no=$row[csf("do_no")];
		$remarks=$row[csf("remarks")];
	}

	$sql_job=sql_select("select a.id, a.job_no, a.style_ref_no, a.buyer_name,b.id as po_id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
	foreach($sql_job as $row)
	{
		$buyer_job_arr[$row[csf("po_id")]]["po_id"]=$row[csf("po_id")];
		$buyer_job_arr[$row[csf("po_id")]]["po_number"]=$row[csf("po_number")];
		$buyer_job_arr[$row[csf("po_id")]]["buyer_name"]=$row[csf("buyer_name")];
		$buyer_job_arr[$row[csf("po_id")]]["job_no"]=$row[csf("job_no")];
		$buyer_job_arr[$row[csf("po_id")]]["style_ref_no"]=$row[csf("style_ref_no")];
	}


	$sql_supplier = sql_select("SELECT id,supplier_name,contact_no,country_id,web_site,email,address_1,address_2,address_3,address_4 FROM  lib_supplier WHERE id = $supplier_id");

   foreach($sql_supplier as $supplier_data) 
	{//contact_no 	
		$row_mst[csf('supplier_id')];
		
		if($supplier_data[csf('address_1')]!='')$address_1 = $supplier_data[csf('address_1')].','.' ';else $address_1='';
		if($supplier_data[csf('address_2')]!='')$address_2 = $supplier_data[csf('address_2')].','.' ';else $address_2='';
		if($supplier_data[csf('address_3')]!='')$address_3 = $supplier_data[csf('address_3')].','.' ';else $address_3='';
		if($supplier_data[csf('address_4')]!='')$address_4 = $supplier_data[csf('address_4')].','.' ';else $address_4='';
		if($supplier_data[csf('contact_no')]!='')$contact_no = $supplier_data[csf('contact_no')].','.' ';else $contact_no='';
		if($supplier_data[csf('web_site')]!='')$web_site = $supplier_data[csf('web_site')].','.' ';else $web_site='';
		if($supplier_data[csf('email')]!='')$email = $supplier_data[csf('email')].','.' ';else $email='';
		//if($supplier_data[csf('country_id')]!=0)$country = $supplier_data[csf('country_id')].','.' ';else $country='';
		$country = $supplier_data['country_id'];
		
		$supplier_address = $address_1;
		$supplier_country =$country;
		$supplier_phone =$contact_no;
		$supplier_email = $email;
	}
	$image_location=return_field_value("image_location","common_photo_library","file_type=1 and form_name='company_details' and master_tble_id='$data[0]'","image_location");
	$varcode_booking_no=$work_order_no;
	?>
	<div style="width:930px;">
    <table width="900" cellspacing="0" align="center">
        <tr>
        	<td rowspan="3" width="70"><img src="../../<? echo $image_location; ?>" height="50" width="60"></td>
            <td colspan="2" style="font-size:xx-large;" align="center"><strong><? echo $company_library[$data[0]]; ?></strong></td>
            <td rowspan="3" colspan="2" id="barcode_img_id"> </td>
        </tr>
        <tr class="form_caption">
        	<td colspan="2" align="center" style="font-size:14px"><? echo $location.",".$address; ?></td>  
        </tr>
        <tr>
            <td colspan="2" align="center" style="font-size:x-large"><strong><? echo $data[2]; ?></strong></td>
        </tr>
    </table>
    <table width="900" cellspacing="0" align="center">
         <tr>
            <td width="300" align="left"><strong>To</strong>,&nbsp;<? echo $attention; ?></td>
            <td width="150"><strong>WO Number:</strong></td>
            <td width="150" align="left"><? echo $work_order_no; ?></td>
            <td><strong>Currency:</strong></td>
            <td align="left"><? echo $currency[$currency_id]; ?></td>
        </tr>
        <tr>
            <td rowspan="4"><? echo $supplier_name_library[$supplier_id]; echo "<br>"; echo $supplier_address;  echo  $lib_country_arr[$country]; echo "<br>"; echo "Cell :".$supplier_phone; echo "<br>"; echo "Email :".$supplier_email; echo "<br>"; echo "Remarks :".$remarks; ?></td>
            <td width="150" align="left" ><strong>WO Date :</strong></td>
            <td width="150" align="left"><? echo $work_order_date; ?></td>
            <td align="left" ><strong>WO Basis:</strong></td>
            <td align="left" ><? echo $wo_basis[$wo_basis_id]; ?></td>
        </tr>
        <tr>
            <td ><strong>Delivery Date :</strong></td>
            <td><? echo change_date_format($delivery_date); ?></td>
            <td align="left"><strong>D/O No.</strong></td>
            <td align="left" ><? echo $do_no; ?></td>
        </tr>
        <tr>
            <td align="right" colspan="5" >&nbsp;</td>
        </tr>
        <tr>
            <td align="right" colspan="5" >&nbsp;</td>
        </tr>
    </table>
         <br>
         <?
		 	if($wo_basis_id==3)
			{
				$buy_job_sty="Buyer Job Style";
			}
			else if($wo_basis_id==2)
			{
				$buy_job_sty="Buyer Style";
			}
		 ?>
    <table align="center" cellspacing="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="90">PO No</th>
            <th width="140"><? echo $buy_job_sty; ?></th>
            <th width="70">Color</th>
            <th width="60">Count</th>
            <th width="250">Item Description</th>
            <th width="50" >UOM</th>
            <th width="70">Quantity </th>
            <th width="60">Rate</th> 
            <th >Amount</th>
        </thead>
        <tbody>
<?
	$store_arr=return_library_array( "select id, store_name from lib_store_location",'id','store_name');
	
	$i=1; $buy_job_sty_val="";
	$mst_id=$dataArray[0][csf('id')];

	$sql_dtls="Select a.id, a.po_breakdown_id, a.color_name, a.yarn_count, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.uom, a.supplier_order_quantity, a.rate, a.amount, b.currency_id from wo_non_order_info_dtls a, wo_non_order_info_mst b  where a.mst_id=b.id and a.mst_id='$data[1]' and a.status_active=1 and a.is_deleted=0";
	//echo $sql_dtls;
	$sql_result = sql_select($sql_dtls); 	
	foreach($sql_result as $row)
	{
		if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			
			$order_quantity+=$row[csf('supplier_order_quantity')];
			$amount += $row[csf('amount')];
			if($wo_basis_id==2)
			{
				$buyer_name_val="";
				$buyer_id=explode(',',$buyer_name);
				foreach($buyer_id as $val)
				{
					if($buyer_name_val=="") $buyer_name_val=$buyer_arr[$val]; else $buyer_name_val.=', '.$buyer_arr[$val];
				}
				
				$buy_job_sty_val=$buyer_name_val."<br>".$style;
			}
			else if($wo_basis_id==3)
			{
				if($row[csf("po_breakdown_id")]!="" && $row[csf("po_breakdown_id")]!=0)
				{
					$buyer_name_val=$buyer_arr[$buyer_job_arr[$row[csf("po_breakdown_id")]]["buyer_name"]]."<br>".$buyer_job_arr[$row[csf("po_breakdown_id")]]["job_no"]."<br>".$buyer_job_arr[$row[csf("po_breakdown_id")]]["style_ref_no"]."<br>";
				}
				$buy_job_sty_val=$buyer_name_val;
			}
		?>
			<tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><? echo $i; ?></td>
                <?
				$feb_des='';
				if($row[csf("yarn_comp_type2nd")]==0)
				{
					$feb_des=$composition[$row[csf("yarn_comp_type1st")]].' '.$row[csf("yarn_comp_percent1st")].' %, '.$yarn_type[$row[csf("yarn_type")]];
				}
				else if( $row[csf("yarn_comp_type2nd")]!=0)
				{
					$feb_des=$composition[$row[csf("yarn_comp_type1st")]].' '.$row[csf("yarn_comp_percent1st")].' %,'.$composition[$row[csf("yarn_comp_type2nd")]].' '.$row[csf("yarn_comp_percent2nd")].' %, '.$yarn_type[$row[csf("yarn_type")]];
				}
				
				?>
                <td><p><? echo $buyer_job_arr[$row[csf("po_breakdown_id")]]["po_number"]; ?>&nbsp;</p></td>
                <td><p><? echo $buy_job_sty_val; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $color_arr[$row[csf("color_name")]]; ?></p></td>
                <td align="center"><p><? echo $count_arr[$row[csf("yarn_count")]]; ?></p></td>
                <td align="center"><p><? echo $feb_des; ?></p></td>
                <td align="center"><p><? echo $unit_of_measurement[$row[csf("uom")]]; ?></p></td>
                <td align="right"><p><? echo number_format($row[csf("supplier_order_quantity")],2); ?></p></td>
                <td align="right"><p><? echo number_format($row[csf("rate")],4,".",""); ?></p></td>
                <td align="right"><p><? echo number_format($row[csf("amount")],2,".",""); $carrency_id=$row[csf('currency_id')]; if($carrency_id==1){$paysa_sent="Paisa";} else if($carrency_id==2){$paysa_sent="CENTS";}  ?></p></td>
			</tr>
			<? $i++; } ?>
        </tbody>
        <tfoot>
                <th colspan="7" align="right">Total </th>
                <th align="right"><? echo number_format($order_quantity,0); ?></th>
                <th>&nbsp;</th>
                <th align="right"><? echo $word_amount=number_format($amount,2,".",""); ?></th>
        </tfoot>
    </table>
    <table width="900" align="center">
        <tr>
        <td colspan="11">&nbsp;  </td>
        </tr>
        <tr>
        <td colspan="11"> Amount in words:<? echo number_to_words($word_amount,$currency[$carrency_id],$paysa_sent); ?> </td>
        </tr>
        <tr>
        <td colspan="11">&nbsp;   </td>
        </tr>
        <tr>
        <td colspan="11">&nbsp;   </td>
        </tr>
    </table>
    <br>
    <table  width="900" class="rpt_table" border="1" cellpadding="0" cellspacing="0" align="center" rules="all">
                <thead>
                <th width="3%">Sl</th><th width="97%">Terms & Condition/Note</th>
                </thead>
                <tbody>
				<?
                //echo "select terms_and_condition from wo_non_order_info_mst where id='$data[1]'"; 
                $data_array=sql_select("select terms_and_condition from wo_non_order_info_mst where id='$data[1]'");
                //echo count($data_array);
                if ( count($data_array)>0)
                {
					$i=0;$k=0;
					foreach( $data_array as $row )
					{
						$term_id=explode(",",$row[csf('terms_and_condition')]);
						
						//print_r($term_id);
						$i++;
						foreach($term_id as $row_term)
						{
							$k++;
							echo "<tr> <td>
							$k</td><td> $lib_terms_condition[$row_term]</td></tr>";
						
						}
					}
                }
                else
                {
					$i=0;
					$data_array=sql_select("select id, terms from  lib_terms_condition");// quotation_id='$data'
					//echo count($data_array)."jahid";
					foreach( $data_array as $row )
					{
						$i++;
						?>
						<tr>
                            <td>
                            <? echo $i;?>
                            </td>
                            <td>
                            <? echo $row[csf('terms')]; ?>
                            </td>
						</tr>
						<? 
					}
                } 
                ?>
                </tbody>
            </table>
     <?
        echo signature_table(42, $data[0], "900px");
     ?>
	</div>
	<script type="text/javascript" src="../../js/jquery.js"></script>
    <script type="text/javascript" src="../../js/jquerybarcode.js"></script>
    <script>
    fnc_generate_Barcode('<? echo $varcode_booking_no; ?>','barcode_img_id');
    </script>
	<?
    exit();			
}
?>