<?
session_start();
include('../../includes/common.php');
 
$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
//------------------------------------------------------------------------------------------------------
if ($action=="load_variable_settings")
{
	echo "$('#sewing_production_variable').val(0);\n";
	$sql_result = sql_select("select sewing_production from  variable_settings_production where company_name=$data and variable_list=1 and status_active=1");
 	foreach($sql_result as $result)
	{
		echo "$('#sewing_production_variable').val(".$result[csf("sewing_production")].");\n";
		//echo "$('#styleOrOrderWisw').val(".$result[csf("sewing_production")].");\n";
	}
 	exit();
}

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location", 140, "select id,location_name from lib_location where status_active =1 and is_deleted=0 and company_id='$data' order by location_name","id,location_name", 1, "-- Select Location --", $selected, "load_drop_down( 'requires/subcon_sewing_output_controller', this.value, 'load_drop_down_floor', 'floor_td' );load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_location').value, 'load_drop_down_sewing_output_line_for_location', 'sewing_line_td' );" );     	 
	exit();
}

if ($action=="load_drop_down_floor")
{
	echo create_drop_down( "cbo_floor", 140, "select id,floor_name from lib_prod_floor where status_active=1 and production_process=5 and is_deleted=0 and location_id='$data' order by floor_name","id,floor_name", 1, "-- Select Floor --", '', "load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_company_name').value, 'load_drop_down_sewing_output_line_for_floor', 'sewing_line_td' );",0 );  
	exit();   	 
}

if($action=="load_drop_down_sewing_output_line_for_company")
{
	echo create_drop_down( "cbo_sewing_line", 110, "select id,line_name from lib_sewing_line where  is_deleted=0 and status_active=1 and company_name='$data' ","id,line_name", 1, "Select Line", $selected, "" );
}

if($action=="load_drop_down_sewing_output_line_for_location")
{
	echo create_drop_down( "cbo_sewing_line", 110, "select id,line_name from lib_sewing_line where  is_deleted=0 and status_active=1 and location_name='$data' ","id,line_name", 1, "Select Line", $selected, "" );
}

if($action=="load_drop_down_sewing_output_line_for_floor")
{
	$data=explode("_",$data);
	//$company_id=$data[0];

	echo create_drop_down( "cbo_sewing_line", 110, "select id,line_name from lib_sewing_line where  is_deleted=0 and status_active=1 and company_name='$data[0]' ","id,line_name", 1, "Select Line", $selected, "" );//and floor_name='$data[1]' 
}

if($action=="order_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
	?>
	<script>
		$(document).ready(function(e) {
            $("#txt_search_common").focus();
        });
		
		function search_populate(str)
		{
			if(str==0) 
			{		
				document.getElementById('search_by_th_up').innerHTML="Order No";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';		 
			}
			else if(str==1) 
			{
				document.getElementById('search_by_th_up').innerHTML="Style Ref. Number";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';
			}
			else //if(str==2)
			{
				var buyer_name = '<option value="0">--- Select Buyer ---</option>';
				<?php 
				$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
				foreach($buyer_arr as $key=>$val)
				{
					echo "buyer_name += '<option value=\"$key\">".mysql_real_escape_string($val)."</option>';";
				} 
				?>
				document.getElementById('search_by_th_up').innerHTML="Select Buyer Name";
				document.getElementById('search_by_td').innerHTML='<select name="txt_search_common" style="width:230px " class="combo_boxes" id="txt_search_common">'+ buyer_name +'</select>';
			}																																													
		}
	
		function js_set_value(id)
		{
			$("#hidden_mst_id").val(id);
			parent.emailwindow.hide();
		}
    </script>
    </head>
    <body>
    <div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="750" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
    		<tr>
        		<td align="center" width="100%">
            		<table  cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
                   		 <thead>                	 
                        	<th width="130">Search By</th>
                        	<th  width="180" align="center" id="search_by_th_up">Enter Order Number</th>
                        	<th width="200">Date Range</th>
                        	<th width="80"><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:80px;" /></th>
                    	</thead>
        				<tr>
                    		<td width="130">  
								<? 
									$searchby_arr=array(0=>"Order No",1=>"Style Ref. Number",2=>"Buyer Name");
									echo create_drop_down( "txt_search_by", 130, $searchby_arr,"", 1, "-- Select Sample --", $selected, "search_populate(this.value)",0 );
                                ?>
                    		</td>
                   			<td width="180" align="center" id="search_by_td">				
								<input type="text" style="width:170px" class="text_boxes"  name="txt_search_common" id="txt_search_common" onKeyDown="if (event.keyCode == 13) document.getElementById('btn_show').click()" />			
            				</td>
                    		<td align="center">
                            	<input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"> To
					  			<input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
					 		</td> 
            		 		<td align="center">
                     			<input type="button" name="btn_show" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_by').value+'_'+document.getElementById('txt_search_common').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>, 'create_po_search_list_view', 'search_div', 'subcon_sewing_output_controller', 'setFilterGrid(\'tbl_po_list\',-1)')" style="width:80px;" />
                            </td>
        				</tr>
             		</table>
          		</td>
        	</tr>
        	<tr>
            	<td  align="center" height="40" valign="middle">
					<? echo load_month_buttons();  ?>
                    <input type="hidden" id="hidden_mst_id">
          		</td>
            </tr>
        	<tr>
                <td align="center" valign="top" id="search_div"></td>
        	</tr>
        </table>    
    </form>
    </div>
    </body>            
    <script src="../../includes/functions_bottom.js" type="text/javascript"></script>
    </html>
	<?
	exit();
}

if($action=="create_po_search_list_view")
{
 	$ex_data = explode("_",$data);
	$txt_search_by = $ex_data[0];
	$txt_search_common = $ex_data[1];
	$txt_date_from = $ex_data[2];
	$txt_date_to = $ex_data[3];
	$company = $ex_data[4];
 	$garments_nature = $ex_data[5];

	$sql_cond="";
	if(trim($txt_search_common)!="")
	{
		if(trim($txt_search_by)==0)
			$sql_cond = " and b.order_no like '%".trim($txt_search_common)."%'";
		else if(trim($txt_search_by)==1)
			$sql_cond = " and b.cust_style_ref like '%".trim($txt_search_common)."%'";
		else if(trim($txt_search_by)==2)
			$sql_cond = " and a.party_id=trim('$txt_search_common')";		
 	}
	if($txt_date_from!="" || $txt_date_to!="") $sql_cond .= " and b.delivery_date between '".change_date_format($txt_date_from,'yyyy-mm-dd')."' and '".change_date_format($txt_date_to,'yyyy-mm-dd')."'";
	
	if($db_type==0)
	{
		$year_cond= "year(a.insert_date)as year";
	}
	else if($db_type==2)
	{
		$year_cond= "TO_CHAR(a.insert_date,'YYYY') as year";
	}
	
	if($db_type==0)
	{
		$group_cond= " group by b.id";
	}
	else if($db_type==2)
	{
		$group_cond= " group by a.id, b.id, b.order_quantity, b.cust_style_ref, a.subcon_job, a.job_no_prefix_num, a.insert_date, a.party_id, b.main_process_id, b.delivery_date, b.order_no, c.item_id";
	}
	
	$sql = "select b.id as po_id, b.order_quantity, b.cust_style_ref, a.subcon_job, a.job_no_prefix_num, $year_cond, a.party_id, b.main_process_id, b.delivery_date, b.order_no, c.item_id, sum(c.plan_cut) as plan_cut, sum(c.qnty) as qnty from subcon_ord_mst a, subcon_ord_dtls b, subcon_ord_breakdown c where a.subcon_job=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.main_process_id='5' and a.id=c.mst_id and b.id=c.order_id and a.company_id='$company' $sql_cond $group_cond order by a.id DESC";
	
	$result = sql_select($sql);
	$party_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');

	$arr=array (4=>$party_arr,6=>$garments_item,8=>$production_process);
	echo  create_list_view("tbl_po_list", "Delivery Date,Job,Year,Order No,Party,Style,Item,Order Qty,Process", "70,50,40,80,100,80,100,80,80","750","250",0, $sql , "js_set_value", "po_id,item_id,order_quantity,order_no,subcon_job,main_process_id,party_id,cust_style_ref", "", 1, "0,0,0,0,party_id,0,item_id,0,main_process_id", $arr , "delivery_date,job_no_prefix_num,year,order_no,party_id,cust_style_ref,item_id,order_quantity,main_process_id", "requires/subcon_sewing_output_controller",'','3,0,0,0,0,0,0,2,0') ;
	exit();
}

if($action=="populate_data_from_search_popup")
{
	$dataArr = explode("**",$data);
	$po_id = $dataArr[0];
	$item_id = $dataArr[1];
	if($db_type==0)
	{
		$group_cond= " group by b.id";
	}
	else if($db_type==2)
	{
		$group_cond= " group by b.id";
	}
	
	 $res="select b.id, sum(c.qnty) as qnty, sum(c.plan_cut) as plan_cut from  subcon_ord_dtls a, subcon_ord_mst b, subcon_ord_breakdown c where b.id=c.mst_id and a.status_active=1 and a.is_deleted=0 and a.main_process_id=5 and a.job_no_mst=b.subcon_job and a.id='$po_id' $group_cond "; 
	$sql_res=sql_select($res);
 	foreach($sql_res as $result)
	{
		
		$total_produced = return_field_value("sum(production_qnty)","subcon_gmts_prod_dtls","order_id='$po_id' and gmts_item_id='$item_id' and production_type=2 and is_deleted=0");
		echo "$('#txt_cumul_sewing_qty').attr('placeholder','".$total_produced."');\n";
		echo "$('#txt_cumul_sewing_qty').val('".$total_produced."');\n";
		$yet_to_produced = $result[csf('qnty')]*1 - $total_produced;
		echo "$('#txt_yet_to_sewing').attr('placeholder','".$yet_to_produced."');\n";
		echo "$('#txt_yet_to_sewing').val('".$yet_to_produced."');\n";
		echo "document.getElementById('txt_mst_id').value  			= '".$result[csf("id")]."';\n"; 
		echo "set_button_status(0, '".$_SESSION['page_permission']."', '',1);\n";
	}
	exit();		
}

if($action=="color_and_size_level")
{ 
	$dataArr = explode("**",$data);
	$po_id = $dataArr[0];
	$item_id = $dataArr[1];
	$variableSettings = $dataArr[2];
	$styleOrOrderWisw = $dataArr[3];
	 
	$color_library=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$size_library=return_library_array( "select id, size_name from lib_size",'id','size_name');
	//#############################################################################################//
	if( $variableSettings==2 ) // color level
	{
		$sql = "SELECT id,item_id,color_id,sum(qnty) as qnty FROM subcon_ord_breakdown WHERE order_id = '$po_id' GROUP BY color_id";
	}
	else if( $variableSettings==3 )//color and size level//
	{
		$sql = "select id, order_id, item_id, size_id,color_id, qnty, (select sum(CASE WHEN subcon_gmts_prod_col_sz.ord_color_size_id=subcon_ord_breakdown.id then prod_qnty ELSE 0 END) from subcon_gmts_prod_col_sz where  production_type=2) as production_qnty from subcon_ord_breakdown where order_id='$po_id' and item_id='$item_id' order by color_id,size_id";
	}
	else// by default color and size level
	{
		$sql = "SELECT id,item_id,color_id,size_id,qnty,plan_cut, (SELECT sum( CASE WHEN order_no THEN order_quantity ELSE 0 END ) FROM subcon_ord_dtls) as production_qnty FROM subcon_ord_breakdown WHERE order_id = '$po_id'  GROUP BY color_id,size_id";
	}
	
	$colorResult = sql_select($sql);
	$colorHTML="";
	$colorID='';
	$chkColor = array();
	$i=0;$totalQnty=0;
	$j=0;$k=0;
	foreach($colorResult as $color)
	{
		$i++;
		if( $variableSettings==2 ) // color level
		{ 
			$colorHTML .='<tr><td>'.$color_library[$color[csf("color_id")]].'</td><td><input type="text" name="colSize" id="colSize_'.$i.'" style="width:80px"  class="text_boxes_numeric" placeholder="'.($color[csf("qnty")]-$color[csf("production_qnty")]).'" onblur="fn_colorlevel_total('.$i.')"><input type="hidden" id="txt_colo_size_mst_id_'.$i.'" name="txt_colo_size_mst_id_'.$i.'" value="'.$color[csf("id")].'"></td></tr>';				
			$totalQnty += $color[csf("qnty")]-$color[csf("prod_qnty")];
			$colorID .= $color[csf("color_id")].",";
		}
		else //color and size level
		{
			if( !in_array( $color[csf("color_id")], $chkColor ) )
			{
				$z=1;
				$k++;
				if( $j!=0 ) $colorHTML .= "</table></div></form>";
				$j=0;
				$colorHTML .= '<h3 align="left" id="accordion_h'.$k.'" style="width:230px" class="accordion_h" onClick="accordion_menu( this.id,\'content_search_panel_'.$k.'\', \'\',1)"> <span id="accordion_h'.$color[csf("color_id")].'span">+</span>'.$color_library[$color[csf("color_id")]].' : <span  id="total_'.$k.'" ></span></h3>';
				$colorHTML .= '<div id="content_search_panel_'.$k.'" style="display:none" class="accord_close"><table id="table_'.$k.'">';
				$chkColor[] = $color[csf("color_id")];			
			}
			$colorID .= $color[csf("size_id")]."*".$color[csf("color_id")].",";
			$colorHTML .='<tr><td>'.$size_library[$color[csf("size_id")]].'</td><td><input type="text" name="colSize" id="colSize'.$k.'___'.$z.'"  class="text_boxes" style="text-align:right;width:100px;"  placeholder="'.($color[csf("qnty")]-$color[csf("production_qnty")]).'" onblur="sum_qnty('.$k.','.$z.' )" ><input type="hidden" id="txt_colo_size_mst_id'.$k.'___'.$z.'" name="txt_colo_size_mst_id'.$k.'___'.$z.'" value="'.$color[csf("id")].'" ></td></tr>';		//fn_total('.$i.')
		}
		$z++;
		$j++;
	}
	$colorHTML .='<input type="hidden" id="txt_span_count" name="txt_span_count" value="'.$k.'">';
	$colorHTML .='<input type="hidden" id="txt_total_row_count" name="txt_total_row_count" value="'.$i.'">';
	if( $variableSettings==2 ){ $colorHTML = '<table id="table_color" class="rpt_table"><thead><th width="100">Color</th><th width="80">Quantity</th></thead><tbody>'.$colorHTML.'</tbody><tfoot><tr><th>Total</th><th><input type="text" id="total_color" placeholder="'.$totalQnty.'" class="text_boxes_numeric" style="width:80px" ></th></tr></tfoot></table>'; }
	echo "$('#breakdown_td_id').html('".addslashes($colorHTML)."');\n";
	$colorList = substr($colorID,0,-1);
	echo "$('#hidden_colorSizeID').val('".$colorList."');\n";
	//#############################################################################################//
	exit();
}

if($action=="show_dtls_listview")
{
	$dataArr = explode("**",$data);
	$po_id = $dataArr[0];
	$item_id = $dataArr[1];
	$sewing_production_variable=$dataArr[2];
	?>	
	<div style="width:100%;">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="750" class="rpt_table">
            <thead>
                <th width="30">SL</th>
                <th width="80" align="center">Sewing Date</th>
                <th width="80" align="center">Rep. Hour</th>
                <th width="80" align="center">Sewing Qty</th>
                <th width="80" align="center">Reject Qty</th>                    
                <th width="80" align="center">Alter Qnty</th>
                <th width="120" align="center">Location</th>
                <th width="80" align="center">Floor</th>
                <th width="" align="center">Level</th>                    
            </thead>
		<? 
			$i=1;
			 $sql="select id, production_date, production_qnty, reject_qnty, floor_id, alter_qnty, spot_qnty, supervisor, challan_no, remarks, line_id, location_id, entry_break_down_type, hour, minute from  subcon_gmts_prod_dtls where production_type=2 and order_id='$po_id' and gmts_item_id='$item_id' and status_active=1 and is_deleted=0 and entry_break_down_type='$sewing_production_variable' order by id ";
			
			$sqlResult =sql_select($sql);
			foreach($sqlResult as $selectResult)
			{
				if ($i%2==0)  
                	$bgcolor="#E9F3FF";
                else
               	 	$bgcolor="#FFFFFF";
			?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="get_php_form_data(<? echo $selectResult[csf('id')]; ?>,'populate_sub_sewing_form_data','requires/subcon_sewing_output_controller');" > 
                    <td width="30" align="center"><? echo $i; ?></td>
                    <td width="80" align="center"><?php echo change_date_format($selectResult[csf('production_date')]); ?></td>
                    <td width="80" align="center"><?php echo $selectResult[csf('hour')]; ?> </td> 
                    <td width="80" align="right"><?php echo $selectResult[csf('production_qnty')]; ?>&nbsp;</td>
                    <td width="80" align="right"><?php echo $selectResult[csf('reject_qnty')]; ?>&nbsp;</td>
                    <td width="80" align="right"><?php echo $selectResult[csf('alter_qnty')]; ?>&nbsp;</td>
                        <?php 
                            $location_name= return_field_value("location_name","lib_location","id='".$selectResult[csf('location_id')]."'");
                        ?>
                    <td width="120" align="center"><p><? echo $location_name; ?></p></td>
                        <?php
                            $floor_name = return_field_value( "floor_name","lib_prod_floor","id='".$selectResult[csf('floor_id')]."'");
                        ?>                
                    <td width="80" align="center"><p><?php echo $floor_name; ?></p></td>  
                                        
                    <td width="" align="center"><p><?php echo $production_update_areas[$selectResult[csf('entry_break_down_type')]]; ?></p></td>                    
                </tr>
			<?php
			$i++;
			}
			?>
		</table>
    </div>
	<?
	exit();
}

if($action=="populate_sub_sewing_form_data")
{
	$sqlResult =sql_select("select c.color_id,sum(b.prod_qnty) as prod_qnty from  subcon_gmts_prod_dtls a,subcon_gmts_prod_col_sz b,subcon_ord_breakdown c  where a.id=b.dtls_id and a.production_date=b.production_date and a.status_active=1 and a.is_deleted=0 and a.production_type='2' and a.id='$data' and c.id=b.ord_color_size_id group by c.color_id");
 	$prod_qnty_sub=array();
	foreach($sqlResult as $result)
	{
		$prod_qnty_sub[$result[csf("color_id")]]=$result[csf("prod_qnty")];
	}
	$sqlResult =sql_select("select c.color_id, c.size_id, a.id, a.company_id, a.location_id, a.floor_id, a.line_id, a.order_id, a.production_date, a.production_qnty, a.reject_qnty, a.alter_qnty, a.spot_qnty, a.supervisor, a.production_type, a.entry_break_down_type, a.table_no, a.challan_no, a.remarks, a.hour, a.minute, b.production_type, b.gmts_item_id, b.production_date, b.ord_color_size_id, b.prod_qnty from subcon_gmts_prod_dtls a,subcon_gmts_prod_col_sz b,subcon_ord_breakdown c where a.id=b.dtls_id and a.production_date=b.production_date and a.status_active=1 and a.is_deleted=0 and a.production_type='2' and a.id='$data' and c.id=b.ord_color_size_id 	
 order by c.color_id");
	$i=0;$k=0;
	 
	$color_size_array=array();
  	foreach($sqlResult as $result)
	{
		if($i==0)
		{
			echo "$('#cbo_location').val('".$result[csf('location_id')]."');\n";
			echo "load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_company_name').value, 'load_drop_down_floor', 'floor_td' );\n";			
			echo "$('#cbo_floor').val('".$result[csf('floor_id')]."');\n";  
			//echo "load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_location').value, 'load_drop_down_floor', 'floor_td' );\n";
			echo "$('#cbo_sewing_line').val('".$result[csf('line_id')]."');\n"; 
			//echo "load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_company_name').value, 'load_drop_down_sewing_output_line_for_company', 'sewing_line_td' );\n";
			//echo "load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_location').value, 'load_drop_down_sewing_output_line_for_location', 'sewing_line_td' );\n";
			//echo "load_drop_down( 'requires/subcon_sewing_output_controller', document.getElementById('cbo_floor').value, 'load_drop_down_sewing_output_line_for_floor', 'sewing_line_td' );\n";
			echo "$('#txt_sewing_date').val('".change_date_format($result[csf('production_date')])."');\n";
			echo "$('#txt_sewing_qty').val('".$result[csf('production_qnty')]."');\n";
			echo "$('#txt_reject_qnty').val('".$result[csf('reject_qnty')]."');\n";    	
			echo "$('#txt_alter_qnty').val('".$result[csf('alter_qnty')]."');\n";
			echo "$('#txt_spot_qnty').val('".$result[csf('spot_qnty')]."');\n";
			echo "$('#txt_super_visor').val('".$result[csf('supervisor')]."');\n";
			if($result[csf('hour')]>12)
			{
				$hour = $result[csf('hour')]-12;  $time=2;
			}
			else if($result[csf('hour')]==12)
			{
				$hour = "00";  $time=1;
			}
			else
			{
				$hour = $result[csf('hour')]; $time=1;
			}
			
			echo "$('#txt_hours').val('".$hour."');\n";
			echo "$('#cbo_time').val('".$time."');\n";	
			echo "$('#txt_challan').val('".$result[csf('challan_no')]."');\n";
			echo "$('#txt_remark').val('".$result[csf('remarks')]."');\n";
			echo "$('#txt_cumul_sewing_qty').val('".$result[csf('total_produced')]."');\n";
			echo "$('#txt_mst_id').val('".$result[csf('id')]."');\n";
			echo "set_button_status(1, permission, 'fnc_subcon_sewing_output_entry',1);\n";
			
			$color_library=return_library_array( "select id, color_name from lib_color",'id','color_name');
			$size_library=return_library_array( "select id, size_name from lib_size",'id','size_name');
			$break_size_library=return_library_array( "select id, size_id from  subcon_ord_breakdown",'id','size_id');
			$break_color_library=return_library_array( "select id, color_id from  subcon_ord_breakdown",'id','color_id');
			$break_plan_cut_library=return_library_array( "select id, plan_cut from  subcon_ord_breakdown",'id','plan_cut');
			$prod_qnty= return_field_value("production_qnty","subcon_gmts_prod_dtls","id");
		}
	$i++;
		//break down of color and size------------------------------------------
 		//#############################################################################################//
		// order wise - color level, color and size level
		$variableSettings =$result[csf('entry_break_down_type')];
		if( $variableSettings==1 ) // gross level
		{
			die; 
		}
		else if( $variableSettings==2 ) // Color level
		{
			$colorHTML .='<tr><td>'.$color_library[$break_color_library[$result[csf("ord_color_size_id")]]].'</td><td><input type="text" name="colorSize" id="colSize_'.$i.'" style="width:80px"  class="text_boxes_numeric" placeholder="'.($break_plan_cut_library[$result[csf("plan_cut_qnty")]]-$result[csf("prod_qnty")]).'" title="'.($break_plan_cut_library[$result[csf("plan_cut_qnty")]]-$result[csf("prod_qnty")]).'" value="'.$result[csf("prod_qnty")].'" onblur="fn_colorlevel_total('.$i.')"><input type="hidden" id="txt_colo_size_mst_id_'.$i.'" name="txt_colo_size_mst_id_'.$i.'" value="'.$result[csf("ord_color_size_id")].'"></td></tr>';				
			$totalQnty =$result[csf("production_qnty")];
			$colorID .= $color_library[$break_color_library[$result[csf("ord_color_size_id")]]].",";
		}
		else if( $variableSettings==3 ) // Color and size level
		{	
			if ( !in_array( $result[csf("color_id")],$color_size_array) )
			{	
				$color_size_array[]=$result[csf("color_id")];
				$z=1;
				$k++;
				if( $j!=0 ) $colorHTML .= "</table></div>";
				$j=0;

				$colorHTML .= '<h3 align="left" id="accordion_h'.$k.'" style="width:230px" class="accordion_h" onClick="accordion_menu( this.id,\'content_search_panel_'.$k.'\', \'\',1);"> <span id="accordion_h'.$color_library[$break_color_library[$result[csf("ord_color_size_id")]]].'span">+</span>'.$color_library[$break_color_library[$result[csf("ord_color_size_id")]]].' : <span id="total_'.$k.'">'.$prod_qnty_sub[$result[csf("color_id")]].'</span></h3>';
				$colorHTML .= '<div id="content_search_panel_'.$k.'" style="display:none" class="accord_close"><table id="table_'.$k.'">';
				$chkColor[] = $result[csf("color_id")];
			}
			$colorID .= $result[csf("ord_color_size_id")]."*".$result[csf("ord_color_size_id")].",";
			$colorHTML .='<tr><td>'.$size_library[$break_size_library[$result[csf("ord_color_size_id")]]].'</td><td><input type="text" name="colSize" id="colSize'.$k.'___'.$z.'"  class="text_boxes_numeric" style="text-align:right;width:100px;" placeholder="'.($break_plan_cut_library[$result[csf("plan_cut_qnty")]]-$result[csf("prod_qnty")]).'"  onblur="sum_qnty('.$k.','.$z.' )" title="'.($break_plan_cut_library[$result[csf("plan_cut_qnty")]]-$result[csf("prod_qnty")]).'" value="'.$result[csf("prod_qnty")].'"><input type="hidden" id="txt_colo_size_mst_id'.$k.'___'.$z.'" name="txt_colo_size_mst_id'.$k.'___'.$z.'" value="'.$result[csf("ord_color_size_id")].'"></td></tr>';	
			$z++;
		}
		$j++; 
	}
	$colorHTML .='<input type="hidden" id="txt_span_count" name="txt_span_count" value="'.$k.'">';
	$colorHTML .='<input type="hidden" id="txt_total_row_count" name="txt_total_row_count" value="'.$i.'">';
	if( $variableSettings==2 ){ $colorHTML = '<table id="table_color" class="rpt_table"><thead><th width="100">Color</th><th width="80">Quantity</th></thead><tbody>'.$colorHTML.'<tbody><tfoot><tr><th>Total</th><th><input type="text" id="total_color" placeholder="'.$totalQnty.'" value="'.$totalQnty.'" class="text_boxes_numeric" style="width:80px" ></th></tr></tfoot></table>'; }
	echo "$('#breakdown_td_id').html('".addslashes($colorHTML)."');\n";
	if( $variableSettings==3 )echo "$totalFn;\n";
	$colorList = substr($colorID,0,-1);
	echo "$('#hidden_colorSizeID').val('".$colorList."');\n";
	exit();
}

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	if ($operation==0)//Insert Here=================		
	{
		$con = connect();
		if($db_type==0)	
		{ 
		mysql_query("BEGIN"); 
		}
		$id=return_next_id("id","subcon_gmts_prod_dtls", 1);
		if(str_replace("'","",$cbo_time)==1)$reportTime = $txt_hours;else $reportTime = 12+str_replace("'","",$txt_hours);

		$field_array="id,company_id,location_id,floor_id,line_id,order_id,gmts_item_id,production_date,production_qnty,reject_qnty,alter_qnty,spot_qnty,hour,supervisor,production_type,entry_break_down_type,challan_no,remarks,is_deleted,status_active,inserted_by,insert_date";
		$data_array="(".$id.",".$cbo_company_name.",".$cbo_location.",".$cbo_floor.",".$cbo_sewing_line.",".$hidden_po_break_down_id.",".$cbo_item_name.",".$txt_sewing_date.",".$txt_sewing_qty.",".$txt_reject_qnty.",".$txt_alter_qnty.",".$txt_spot_qnty.",".$reportTime.",".$txt_super_visor.",2,".$sewing_production_variable.",".$txt_challan.",".$txt_remark.",0,1,".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		//echo "insert into subcon_gmts_prod_dtls (".$field_array.") values ".$data_array;
 		$rID=sql_insert("subcon_gmts_prod_dtls",$field_array,$data_array,0);
//==========================Insert subcon_gmts_prod_col_sz Here=================		
		$dtls_id=return_next_id("id", "subcon_gmts_prod_col_sz", 1);
		$field_array1="id,dtls_id,production_type,gmts_item_id,production_date,ord_color_size_id,prod_qnty";
		
		if(str_replace("'","",$sewing_production_variable)==2)//color level wise 
		{		
			for($i=1; $i<=$total_row; $i++)
			{
				$txt_colo_size_mst_id="txt_colo_size_mst_id_".$i;
				$colSize="colSize_".$i;
				if ($i!=1) $data_array1 .=",";
				$data_array1 .= "(".$dtls_id.",".$id.",2,".$cbo_item_name.",".$txt_sewing_date.",".$$txt_colo_size_mst_id.",".$$colSize.")";
				
				$dtls_id=$dtls_id+1;
			}
		}
		if(str_replace("'","",$sewing_production_variable)==3)//color and size wise 
		{
			$k=1;$j=1;$v=0;$tt=0;
			$tot_row=explode(",",$tot_row);
			for($k=1; $k<=$tot_span; $k++)
			{
				$tt=$k-1;
				for($i=1; $i<=$tot_row[$tt]; $i++)
				{
					$v++;
					$txt_colo_size_mst_id="txt_colo_size_mst_id".$k."___".$i;
					$colSize="colSize".$k."___".$i;
					//echo $colSize; die;
					if ($v!=1) $data_array1 .=",";
					$data_array1 .= "(".$dtls_id.",".$id.",2,".$cbo_item_name.",".$txt_sewing_date.",".$$txt_colo_size_mst_id.",".$$colSize.")";
					$dtls_id=$dtls_id+1;
				}
				$j++;
			}
		}
		if(str_replace("'","",$sewing_production_variable)==2 || str_replace("'","",$sewing_production_variable)==3)
		{ 
			//echo "insert into subcon_gmts_prod_col_sz (".$field_array1.") values ".$data_array1; die;
			$dtlsrID=sql_insert("subcon_gmts_prod_col_sz",$field_array1,$data_array1,1);
		}
		
		if($db_type==0)
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $dtlsrID)
				{
					mysql_query("COMMIT");  
					echo "0**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}else{
				if($rID)
				{
					mysql_query("COMMIT");  
					echo "0**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $dtlsrID)
				{
					oci_commit($con);
					echo "0**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
			else
			{
				if($rID)
				{
					oci_commit($con);
					echo "0**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		disconnect($con);
		die;
	}
//==========================Update Here=================		
	else if ($operation==1)
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
//==========================Update subcon_gmts_prod_dtls Here=================		
		$id=str_replace("'",'',$txt_mst_id);
			
		$field_array="location_id*floor_id*line_id*production_qnty*production_date*reject_qnty*alter_qnty*spot_qnty*hour*supervisor*challan_no*remarks*is_deleted*status_active*updated_by*update_date";
					
		$data_array="".$cbo_location."*".$cbo_floor."*".$cbo_sewing_line."*".$txt_sewing_qty."*".$txt_sewing_date."*".$txt_reject_qnty."*".$txt_alter_qnty."*".$txt_spot_qnty."*".$txt_hours."*".$txt_super_visor."*".$txt_challan."*".$txt_remark."*'0'*'1'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		//echo "update subcon_gmts_prod_dtls  SET (".$field_array.") values ".$data_array; die;			
		$rID=sql_update("subcon_gmts_prod_dtls",$field_array,$data_array,"id","".$txt_mst_id."",0);
//==========================Update subcon_gmts_prod_col_sz Here=================		
		$dtlsrDelete = execute_query("delete from subcon_gmts_prod_col_sz where dtls_id=$txt_mst_id",0);//color level wise 
		$dtls_id=return_next_id("id", "subcon_gmts_prod_col_sz", 1);
		$field_array1="id,dtls_id,production_type,gmts_item_id,production_date,ord_color_size_id,prod_qnty";
		if(str_replace("'","",$sewing_production_variable)==2)//color level wise 
		{
			for($i=1; $i<=$total_row; $i++)
			{
				$txt_colo_size_mst_id="txt_colo_size_mst_id_".$i;
				$colSize="colSize_".$i;
				if ($i!=1) $data_array1 .=",";
				$data_array1 .= "(".$dtls_id.",".$id.",2,".$cbo_item_name.",".$txt_sewing_date.",".$$txt_colo_size_mst_id.",".$$colSize.")";
				
				$dtls_id=$dtls_id+1;
			}
		}
		if(str_replace("'","",$sewing_production_variable)==3)//color and size wise 
		{
			$k=1;$j=1;$v=0;$tt=0;
			$tot_row=explode(",",$tot_row);
			for($k=1; $k<=$tot_span; $k++)
			{
				$tt=$k-1;
				for($i=1; $i<=$tot_row[$tt]; $i++)
				{
					$v++;
					$txt_colo_size_mst_id="txt_colo_size_mst_id".$k."___".$i;
					$colSize="colSize".$k."___".$i;
					if ($v!=1) $data_array1 .=",";
					$data_array1 .= "(".$dtls_id.",".$id.",2,".$cbo_item_name.",".$txt_sewing_date.",".$$txt_colo_size_mst_id.",".$$colSize.")";
					$dtls_id=$dtls_id+1;
				}
				$j++;
			}
		}
		if(str_replace("'","",$sewing_production_variable)==2 || str_replace("'","",$sewing_production_variable)==3)
		{  
			$dtlsrID=sql_insert("subcon_gmts_prod_col_sz",$field_array1,$data_array1,1);
		}
		if($db_type==0)
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $dtlsrID && $dtlsrDelete)
				{
					mysql_query("COMMIT");  
					echo "1**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}else{
				if($rID)
				{
					mysql_query("COMMIT");  
					echo "1**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $dtlsrID && $dtlsrDelete)
				{
					oci_commit($con);
					echo "1**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
			else
			{
				if($rID)
				{
					oci_commit($con);
					echo "1**".str_replace("'","",$hidden_po_break_down_id);
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}		
		disconnect($con);
		die;
	}
}
?>