<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$size_arr=return_library_array( "select id, size_name from lib_size",'id','size_name');
$buyer_arr=return_library_array( "select id, buyer_name from  lib_buyer",'id','buyer_name');
$order_number_arr=return_library_array( "select id, po_number from   wo_po_break_down",'id','po_number');
$table_no_library=return_library_array( "select id,table_no  from  lib_cutting_table", "id", "table_no"  );
$color_arr=return_library_array( "select id,color_name  from  lib_color", "id", "color_name"  );

 //--------------------------------------------------------------------------------------------
if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_name", 140, "select id,location_name from lib_location where status_active =1 and is_deleted=0 and company_id='$data' order by location_name","id,location_name", 1, "-- Select Location --", $selected, "load_drop_down( 'requires/cut_and_lay_roll_wise_entry_controller', this.value, 'load_drop_down_floor', 'floor_td' )" );     	 
	exit();
}
if ($action=="load_drop_down_floor")
{
	echo create_drop_down( "cbo_floor_name", 140, "select id,floor_name from lib_prod_floor where production_process=1 and status_active =1 and is_deleted=0 and location_id='$data' order by floor_name","id,floor_name", 1, "-- Select Floor --", $selected, "",0 );     	 
}
if($db_type==0){ $insert_year="SUBSTRING_INDEX(b.insert_date, '-', 1)";}
else if($db_type==2){ $insert_year="extract(year from b.insert_date)";}

if ($action=="load_drop_down_buyer")
{    
     $data=explode("**",$data);
	 $sql="select distinct c.id,c.buyer_name from  wo_po_break_down a,wo_po_details_master b,lib_buyer c where  a.job_no_mst=b.job_no and b.company_name=".$data[2]."  and job_no_prefix_num='".$data[0]."' and $insert_year='".$data[1]."' and b.buyer_name=c.id and a.status_active=1";
	$result=sql_select($sql);
	foreach($result as $val)  
	{
		$buyer_value=$val[csf('buyer_name')];
	}
   echo create_drop_down( "txt_buyer_name", 140,$sql, "id,buyer_name", 0, "select Buyer" ,$buyer_value);
   exit();
}
if ($action=="load_drop_down_job")
{    
     $data=explode("**",$data);
	 $sql="select distinct b.job_no from  wo_po_break_down a,wo_po_details_master b where  a.job_no_mst=b.job_no and b.company_name=".$data[2]."  and job_no_prefix_num='".$data[0]."' and $insert_year='".$data[1]."' and  a.status_active=1 and  b.status_active=1";
	$result=sql_select($sql);
	foreach($result as $val)  
	{
	 $job_value=$val[csf('job_no')];
	}
	?>
      <input style="width:140px;" type="text"  onDblClick="openmypage_jobNo()" class="text_boxes" autocomplete="off" placeholder="Browse/Write" name="txt_job_no" id="txt_job_no" onKeyDown="if (event.keyCode == 13) document.getElementById(this.id).ondblclick()" value="<? echo $job_value; ?>" /> 
    
    <?

   exit();
}

if ($action=="load_drop_down_order")
{   
    $data=explode("**",$data);
	$sql="select id,po_number from  wo_po_break_down where job_no_mst='".$data[0]."' and status_active=1";
	$result=sql_select($sql);
	foreach($result as $val)
		{
			$order_item_id=$val[csf('id')];
		}
    echo create_drop_down( "cboorderno_1", 120, $sql,"id,po_number", 1, "select order","", "change_data(this.value,this.id)","");
    exit();
}

if ($action=="load_drop_down_order_garment")
{
	$ex_data = explode("_",$data);

	$gmt_item_arr=return_library_array( "select a.gmts_item_id from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id=".$ex_data[0]." and a.status_active=1",'id','gmts_item_id');
    $gmt_item_id=implode(",",$gmt_item_arr);
	if(count($gmt_item_arr)==1)
        {
	   
	     echo create_drop_down( "cbogmtsitem_$ex_data[2]", 120, $garments_item,"", 1, "-- Select Item --", $gmt_item_id, "change_color(this.id,this.value)","",$gmt_item_id);
	    }
     if(count($gmt_item_arr)>1)
	    {
		  echo create_drop_down( "cbogmtsitem_$ex_data[2]", 120, $garments_item,"", 1, "-- Select Item --", $selected, "change_color(this.id,this.value)","",$gmt_item_id);
         }
	 if(count($gmt_item_arr)==0)
		  {
		  echo create_drop_down( "cbogmtsitem_$ex_data[2]", 120, $blank_array,"", 1, "-- Select Item --", $selected, "","");
		  }
      exit();
}

if ($action=="load_drop_down_color")
{
	$ex_data = explode("_",$data);
	$color_item_arr=return_library_array( "select distinct a.id,a.color_name from lib_color a,wo_po_color_size_breakdown b where a.id=b.color_number_id and b.po_break_down_id=".$ex_data[0]." and item_number_id=".$ex_data[1]."");
    $color_item_id=implode(",",$color_item_arr);
    if(count($color_item_arr)==1)
        { 
		echo create_drop_down( "cbocolor_$ex_data[2]", 130, "select distinct a.id,a.color_name from lib_color a,wo_po_color_size_breakdown b where a.id=b.color_number_id and b.po_break_down_id=".$ex_data[0]." and item_number_id=".$ex_data[1]."","id,color_name", 1, "select color",$color_item_id, "change_marker(this.id,this.value)");
		   exit();
		}
	if(count($gmt_item_arr)==0)
        { 
		echo create_drop_down( "cbocolor_$ex_data[2]", 130, $blank_array,"id,color_name", 1, "select color", $selected, "");
		   exit();
		}
	else
		{
		echo create_drop_down( "cbocolor_$ex_data[2]", 130, "select distinct a.id,a.color_name from lib_color a,wo_po_color_size_breakdown b where a.id=b.color_number_id and b.po_break_down_id=".$ex_data[0]." and item_number_id=".$ex_data[1]."","id,color_name", 1, "select color", $selected, "change_marker(this.id,this.value)");	
		}
}

if ($action=="load_drop_down_order_qty")
{
	$ex_data = explode("_",$data);

	 $sql="select sum(plan_cut_qnty) as plan_qty from  wo_po_color_size_breakdown where po_break_down_id=".$ex_data[0]." and item_number_id=".$ex_data[1]." and color_number_id=".$ex_data[2]." and status_active=1 group by po_break_down_id,item_number_id,color_number_id ";
	$result=sql_select($sql);
	foreach($result as $row)
		{
			
			echo "document.getElementById('txtorderqty_$ex_data[3]').value  = '".($row[csf("plan_qty")])."';\n"; 
			$plan_qty=$row[csf("plan_qty")];
		
		}

	$sql_marker="select sum(marker_qty) as mark_qty from  ppl_cut_lay_dtls where order_id=".$ex_data[0]." and gmt_item_id=".$ex_data[1]." and color_id=".$ex_data[2]." and status_active=1 group by order_id,gmt_item_id,color_id ";
	$result=sql_select($sql_marker);
		foreach($result as $rows)
		{
			
			echo "document.getElementById('txttotallay_$ex_data[3]').value  = '".($rows[csf("mark_qty")])."';\n"; 
		    $marker_qty=$rows[csf("mark_qty")];
		}
		$lay_balance=$plan_qty-$marker_qty;
		echo "document.getElementById('txtlaybalanceqty_$ex_data[3]').value  = $lay_balance\n"; 
}

if ($action=="load_drop_down_ship")
{
	$ex_data = explode("_",$data);
	$sql="select id,pub_shipment_date from  wo_po_break_down where id='".$ex_data[0]."' and status_active=1";
	$result=sql_select($sql);
	foreach($result as $row)
	{
	  $ship_data=$row[csf('pub_shipment_date')];
	}
		?>
		   <input style="width:80px;" type="text"   class="datepicker" autocomplete="off"  name="txtshipdate_<? echo $ex_data[2]; ?>" id="txtshipdate_<? echo $ex_data[2]; ?>"  placeholder="Display" value="<? echo change_date_format($ship_data); ?>" readonly/>  
		<?
}

if ($action=="tna_date_status")
{
	$ex_data = explode("**",$data);
	$cut_start_date=$ex_data[0];
	$cut_end_date=$ex_data[1];
	$order_all=$ex_data[2];
	//echo $cut_start_date;die;
	//**********************************Tna Date*********************************************************************************************
	for($sl=1; $sl<=$row_num; $sl++)
	   {
			$cbo_order_id="cboorderno_".$sl;
			if($tna_order!="") $tna_order.=",".$$cbo_order_id;
			else $tna_order.=$$cbo_order_id;
	   }
	$tna_variable=return_field_value("tna_integrated","variable_order_tracking"," company_name=$ex_data[3] AND variable_list=14");
	if($tna_variable==1)
	{
	  $min_tna_date=return_field_value(" min(a.task_start_date) as min_start_date","tna_process_mst a, lib_tna_task b"," b.task_name=a.task_number and po_number_id in ($order_all) and task_name=84","min_start_date");
	  $max_tna_date=return_field_value("max(a.task_finish_date) as max_end_date ","tna_process_mst a, lib_tna_task b"," b.task_name=a.task_number and po_number_id in ($order_all) and task_name=84","max_end_date");
	  
	//  $min_start_date=date("Y-m_d",strtotime($min_start_date));
	  $max_end_date=date("Y-m_d",strtotime($max_tna_date));
	  $cut_start_date=date("Y-m_d",strtotime($cut_start_date));
	  $cut_end_date=date("Y-m_d",strtotime($cut_end_date));
	  if($cut_end_date>$max_end_date) 
	  {
		 $sql_tna_date=sql_select("select a.po_number_id, a.task_start_date,a.task_finish_date	from  tna_process_mst a, lib_tna_task b where b.task_name=a.task_number and po_number_id in ($order_all) and task_name=84");
		 if(count($sql_tna_date)>0)
			 {
				 foreach($sql_tna_date as $row)
				 {
					 if($poNumber=="")
					 {
						$poNumber=$order_number_arr[$row[csf('po_number_id')]];
						$po_st_date=$row[csf('task_start_date')];
						$po_en_date=$row[csf('task_finish_date')];
						$po_end_date=date("d-m-Y",strtotime($po_en_date));
						$po_start_date=date("d-m-Y",strtotime($po_st_date));
					 }
					 else
					 {
						$poNumber=$poNumber."**".$order_number_arr[$row[csf('po_number_id')]]; 
						$po_st_date=$row[csf('task_start_date')];
						$po_en_date=$row[csf('task_finish_date')];
						$po_start_date=$po_start_date."**".date("d-m-Y",strtotime($po_st_date));
						$po_end_date=$po_end_date."**".date("d-m-Y",strtotime($po_en_date));
					 }
				 }
			  $min_start_date=date("d-m-Y",strtotime($min_tna_date));
			  $max_end_date=date("d-m-Y",strtotime($max_tna_date)); 
			  echo "0##".$poNumber."##".$po_start_date."##".$po_end_date."##".$min_start_date."##".$max_end_date;die;
		 }
		  else echo 1;die;
	  }
	echo 1;die;
	}
	else echo 2;die;
	
		//***********************************End Tna date*******************************************************************************************
}

if($action=="roll_popup")
{
  	echo load_html_head_contents("Plies Info Roll Wise","../../../", 1, 1, '','1','');
	extract($_REQUEST);
	//$roll_maintained=1;
?>
	<script>
		var roll_maintained=<? echo $roll_maintained; ?>;
		var rollData='<? echo $rollData; ?>';
		var scanned_barcode=new Array(); var roll_details_array=new Array(); var barcode_array=new Array();
		<?
			$scanned_barcode_array=array();
			$scanned_barcode_data=sql_select("select barcode_no from pro_roll_details where entry_form=77 and status_active=1 and is_deleted=0");
			foreach($scanned_barcode_data as $row)
			{
				$scanned_barcode_array[]=$row[csf('barcode_no')];
			}
			$jsscanned_barcode_array= json_encode($scanned_barcode_array);
			echo "scanned_barcode = ". $jsscanned_barcode_array . ";\n";

			$data_array=sql_select("select c.barcode_no, c.roll_id, c.roll_no, c.qnty from pro_grey_batch_dtls b, pro_roll_details c where b.id=c.dtls_id and c.entry_form=72 and c.po_breakdown_id=$order_no and b.color_id=$color and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0");
			$roll_details_array=array(); $barcode_array=array(); 
			foreach($data_array as $row)
			{
				$roll_details_array[$row[csf("barcode_no")]]['roll_id']=$row[csf("roll_id")];
				$roll_details_array[$row[csf("barcode_no")]]['roll_no']=$row[csf("roll_no")];
				$roll_details_array[$row[csf("barcode_no")]]['qnty']=$row[csf("qnty")];
				
				$barcode_array[$row[csf("barcode_no")]]=$row[csf("barcode_no")];
			}
			
			$jsroll_details_array= json_encode($roll_details_array);
			echo "var roll_details_array = ". $jsroll_details_array . ";\n";
			
			$jsbarcode_array= json_encode($barcode_array);
			echo "var barcode_array = ". $jsbarcode_array . ";\n";
		?>
				
		$(document).ready(function(e) {
            if(roll_maintained==1)
			{
				$('#barcode_div').show();
			}
			else
			{
				$('#barcode_div').hide();
			}
			
			if(rollData!="")
			{
				var data=rollData.split("**");
				for(var k=0; k<data.length; k++)
				{
					var datas=data[k].split("=");
					var barcode_no=datas[0];
					var rollNo=datas[1];
					var rollId=datas[2];
					var rollWgt=datas[3];
					var plies=datas[4];
					
					var row_num=$('#txt_tot_row').val();
					if($('#barcodeNo_'+row_num).val()!="")
					{
						add_break_down_tr(row_num);
						row_num++;
					}
					
					$("#barcodeNo_"+row_num).val(barcode_no);
					$("#rollNo_"+row_num).val(rollNo);
					$("#rollId_"+row_num).val(rollId);
					$("#rollWgt_"+row_num).val(rollWgt);
					$("#plies_"+row_num).val(plies);
					
					if( jQuery.inArray( barcode_no, scanned_barcode )>-1) 
					{ 
						scanned_barcode.push(barcode_no); 
					}
				}
			}
        });	
		
		function add_break_down_tr( i )
		{ 
			//var row_num=$('#tbl_list_search tbody tr').length;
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
			  'value': function(_, value) { return '' }              
			});
			 
			}).end();
			
			$("#tr_"+i).after(clone);
			
			$('#rollNo_'+row_num).removeAttr("onBlur").attr("onBlur","roll_duplication_check("+row_num+");");
			
			$('#increase_'+row_num).removeAttr("value").attr("value","+");
			$('#decrease_'+row_num).removeAttr("value").attr("value","-");
			$('#increase_'+row_num).removeAttr("onclick").attr("onclick","add_break_down_tr("+row_num+");");
			$('#decrease_'+row_num).removeAttr("onclick").attr("onclick","fn_deleteRow("+row_num+");");
			
			$('#txt_tot_row').val(row_num);
		}
		
		function fn_deleteRow(rowNo) 
		{ 
			var numRow = $('#tbl_list_search tbody tr').length; 
			if(numRow!=1)
			{
				$("#tr_"+rowNo).remove();
				var bar_code=$('#barcodeNo_'+row_num).val();
				var index = scanned_barcode.indexOf(bar_code);
				scanned_barcode.splice(index,1);
			}
		}
		
		function roll_duplication_check(row_id)
		{
			var row_num=$('#tbl_list_search tr').length;
			var roll_no=$('#rollNo_'+row_id).val();
			
			if(roll_no*1>0)
			{
				for(var j=1; j<=row_num; j++)
				{
					if(j==row_id)
					{
						continue;
					}
					else
					{
						var roll_no_check=$('#rollNo_'+j).val();	
						if(roll_no==roll_no_check)
						{
							alert("Duplicate Roll No.");
							$('#rollNo_'+row_id).val('');
							return;
						}
					}
				}
			}
		}
		
		$('#txt_bar_code_num').live('keydown', function(e) {
			if (e.keyCode === 13) 
			{
				e.preventDefault();
				var bar_code=$('#txt_bar_code_num').val();
				
				if(!barcode_array[bar_code])
				{ 	
					alert('Barcode is Not Valid');
					$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
					 {
						$('#messagebox_main', window.parent.document).html('Barcode is Not Valid.').removeClass('messagebox').addClass('messagebox_error').fadeOut(5500);
					 });
					 $('#txt_bar_code_num').val('');
					return; 
				}

				if( jQuery.inArray( bar_code, scanned_barcode )>-1) 
				{ 
					alert('Sorry! Barcode Already Scanned.'); 
					$('#txt_bar_code_num').val('');
					return; 
				}
				
				var row_num=$('#txt_tot_row').val();
				if($('#barcodeNo_'+row_num).val()!="")
				{
					add_break_down_tr(row_num);
					row_num++;
				}
				load_data(row_num, bar_code);
			}
		});
		
		function openmypage_barcode()
		{ 
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe','cut_and_lay_roll_wise_entry_controller.php?order_no='+<? echo $order_no; ?>+'&color='+<? echo $color; ?>+'&action=barcode_popup','Barcode Popup', 'width=480px,height=300px,center=1,resize=1,scrolling=0','../../')
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var barcode_nos=this.contentDoc.getElementById("hidden_barcode_nos").value; //Barcode Nos
				
				if(barcode_nos!="")
				{
					var barcode_upd=barcode_nos.split(",");
					var row_num=$('#txt_tot_row').val();
					for(var k=0; k<barcode_upd.length; k++)
					{
						if($('#barcodeNo_'+row_num).val()!="")
						{
							add_break_down_tr(row_num);
							row_num++;
						}
						
						var bar_code=barcode_upd[k];
						load_data(row_num, bar_code);
					}
				}
			}
		}
		
		function load_data(row_num, bar_code)
		{
			if(bar_code=="") bar_code=0;
			$("#barcodeNo_"+row_num).val(bar_code);
			$("#rollNo_"+row_num).val(roll_details_array[bar_code]['roll_no']);
			$("#rollId_"+row_num).val(roll_details_array[bar_code]['roll_id']);
			$("#rollWgt_"+row_num).val(roll_details_array[bar_code]['qnty']);
			scanned_barcode.push(bar_code);
		}
		
		function fnc_close()
		{
			var save_string='';	var tot_plies='';
			$("#tbl_list_search").find('tr').each(function()
			{
				var barcodeNo=$(this).find('input[name="barcodeNo[]"]').val();
				var rollNo=$(this).find('input[name="rollNo[]"]').val();
				var rollId=$(this).find('input[name="rollId[]"]').val();
				var rollWgt=$(this).find('input[name="rollWgt[]"]').val();
				var plies=$(this).find('input[name="plies[]"]').val();
				
				if(plies*1>0)
				{
					tot_plies=tot_plies*1+plies*1;
					if(barcodeNo=="") barcodeNo=0;
					if(save_string=="")
					{
						save_string=barcodeNo+"="+rollNo+"="+rollId+"="+rollWgt+"="+plies;
					}
					else
					{
						save_string+="**"+barcodeNo+"="+rollNo+"="+rollId+"="+rollWgt+"="+plies;
					}
				}
			});
			
			$('#hide_data').val( save_string );
			$('#hide_plies').val( tot_plies );
			
			parent.emailwindow.hide();
		}
		
    </script>
</head>
<body>
<div align="center" style="width:100%; overflow-y:hidden;" >
	<fieldset style="width:590px">
    	<div style="margin-bottom:5px; display:none" id="barcode_div">
            <strong>Barcode Number</strong>&nbsp;&nbsp;
            <input type="text" name="txt_bar_code_num" id="txt_bar_code_num" class="text_boxes_numeric" style="width:170px;" onDblClick="openmypage_barcode()" placeholder="Browse/Write/scan"/>
        </div>
        <table width="590" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" id="tbl_list_search">
            <thead>
                <th>Roll Number</th>
                <th>Roll Weight</th>
				<? 
					$disbled=""; 
					if($roll_maintained==1) 
					{
						echo "<th>Barcode No</th>"; 
						$disbled="disabled";
					} 
				?>
                <th>Plies</th>
                <th></th>
            </thead>
            <tbody>
				<?
                    $save_string=explode("**",$actual_po_infos); $actual_po_data_array=array(); $i=0;
                    foreach($save_string as $value)
                    {
                        $value=explode("=",$value);
                        $actual_po_data_array[$value[0]]=$value[1];
                    }
                ?>
                <tr id="tr_1" class="general">
                    <td>
                        <input type="text" id="rollNo_1" name="rollNo[]" class="text_boxes_numeric" style="width:110px" onBlur="roll_duplication_check(1);" value="" <? echo $disbled; ?> />
                         <input type="hidden" id="rollId_1" name="rollId[]" value=""/>
                    </td>
                    <td>
                        <input type="text" id="rollWgt_1" name="rollWgt[]" class="text_boxes_numeric" value="" style="width:100px" <? echo $disbled; ?>/>
                    </td>
                    <? if($roll_maintained==1) 
                    { 
                    ?>
                        <td><input type="text" id="barcodeNo_1" name="barcodeNo[]" class="text_boxes_numeric" value="" style="width:100px" disabled/></td>
                    <?
                    } 
					else
					{
					?>
                        <td style="display:none"><input type="text" id="barcodeNo_1" name="barcodeNo[]" class="text_boxes_numeric" value="" style="width:100px" disabled/></td>
                    <?
					}
                    ?>
                    <td>
                        <input type="text" id="plies_1" name="plies[]" class="text_boxes_numeric" value="" style="width:100px"/> 
                    </td>
                    <td width="70">
                    	<? if($roll_maintained!=1) 
						{ 
						?>
							 <input type="button" id="increase_1" name="increase[]" style="width:30px" class="formbutton" value="+" onClick="add_break_down_tr(1)" />	
						<?
						} 
						?>
                        <input type="button" id="decrease_1" name="decrease[]" style="width:30px" class="formbutton" value="-" onClick="fn_deleteRow(1);" />
                    </td>
                </tr>
            </tbody>
        </table>
        <div align="center" style="margin-top:10px">
            <input type="button" class="formbutton" onClick="fnc_close()" value="Close" style="width:100px"/>
            <input type="hidden" id="hide_plies" />
            <input type="hidden" id="hide_data" />
            <input type="hidden" name="txt_tot_row" id="txt_tot_row" class="text_boxes" value="1">
        </div>
	</fieldset>
</div>    
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="barcode_popup")
{
	echo load_html_head_contents("Barcode Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 
	<script>
	
		$(document).ready(function(e) {
            setFilterGrid('tbl_list_search',-1);
        });
		
		var selected_id = new Array();
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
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
			
			$('#hidden_barcode_nos').val( id );
		}
		
		function fnc_close()
		{
			parent.emailwindow.hide();
		}
		
    </script>

</head>

<body>
<div align="center" style="width:450px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:440px; margin-left:2px">
            <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="420">
                <thead>
                    <th width="50">SL</th>
                    <th width="130">Barcode No</th>
                    <th width="100">Roll No</th>
                    <th>Roll Qty.</th>
                </thead>
            </table>
            <div style="width:420px; max-height:200px; overflow-y:scroll" id="list_container" align="left"> 
                <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="400" id="tbl_list_search">  
                    <? 
					$scanned_barcode_arr=array();
					$barcodeData=sql_select( "select barcode_num from pro_roll_details where entry_form=77 and status_active=1 and is_deleted=0");
					foreach ($barcodeData as $row)
					{
						$scanned_barcode_arr[$row[csf('barcode_num')]]=$row[csf('barcode_num')];
					}
					
                    $i=1;
                    $data_array=sql_select("select c.barcode_no, c.roll_id, c.roll_no, c.qnty from pro_grey_batch_dtls b, pro_roll_details c where b.id=c.dtls_id and c.entry_form=72 and c.po_breakdown_id=$order_no and b.color_id=$color and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0");
					foreach($data_array as $row)
                    {  
                        if($scanned_barcode_arr[$row[csf('barcode_no')]]=="")
						{
							if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
						?>
							<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i; ?>)"> 
                                <td width="50">
                                    <? echo $i; ?>
                                     <input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i; ?>" value="<?php echo $row[csf('barcode_no')]; ?>"/>
                                </td>
                                <td width="130"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
                                <td width="100"><? echo $row[csf('roll_no')]; ?></td>
                                <td align="right"><? echo number_format($row[csf('qnty')],2); ?></td>
                            </tr>
						<? 
						$i++;
						}
                    } 
                    ?>
                </table>
            </div>
            <table width="420">
                <tr>
                    <td align="center" >
                        <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
                        <input type="hidden" name="hidden_barcode_nos" id="hidden_barcode_nos">  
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

if($action=="create_barcode_search_list_view")
{
	$data = explode("_",$data);
	
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$company_id =$data[2];

	if($company_id==0) { echo "Please Select Company First."; die; }

	$search_field_cond="";
	if(trim($data[0])!="")
	{
		if($search_by==1) $search_field_cond="and d.po_number like '$search_string'";
	}
	
	$scanned_barcode_arr=array();
	$barcodeData=sql_select( "select barcode_num from pro_grey_prod_delivery_dtls where entry_form=56 and status_active=1 and is_deleted=0");
	foreach ($barcodeData as $row)
	{
		$scanned_barcode_arr[$row[csf('barcode_num')]]=$row[csf('barcode_num')];
	}
	
	$sql="SELECT a.recv_number, c.barcode_no, c.roll_no, c.qnty, d.po_number, d.pub_shipment_date, d.job_no_mst FROM inv_receive_master a, pro_grey_prod_entry_dtls b, pro_roll_details c, wo_po_break_down d WHERE a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id=d.id and a.company_id=$company_id and a.entry_form=2 and c.entry_form=2 and c.status_active=1 and c.is_deleted=0 and c.roll_no>0 $search_field_cond"; 
	//echo $sql;//die;
	$result = sql_select($sql);
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="120">System Id</th>
            <th width="110">Job No</th>
            <th width="110">Order No</th>
            <th width="80">Shipment Date</th>
            <th width="100">Barcode No</th>
            <th width="60">Roll No</th>
            <th>Roll Qty.</th>
        </thead>
	</table>
	<div style="width:740px; max-height:210px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
				if($scanned_barcode_arr[$row[csf('barcode_no')]]=="")
				{
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i; ?>)"> 
						<td width="40">
							<? echo $i; ?>
							 <input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i; ?>" value="<?php echo $row[csf('barcode_no')]; ?>"/>
						</td>
						<td width="120"><p><? echo $row[csf('recv_number')]; ?></p></td>
						<td width="110"><p><? echo $row[csf('job_no_mst')]; ?></p></td>
						<td width="110"><p><? echo $row[csf('po_number')]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
						<td width="100"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
						<td width="60"><? echo $row[csf('roll_no')]; ?></td>
						<td align="right"><? echo number_format($row[csf('qnty')],2); ?></td>
					</tr>
				<?
					$i++;
				}
			}
        	?>
        </table>
    </div>
    <table width="720">
        <tr>
            <td align="center" >
                <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
            </td>
        </tr>
    </table>
<?	
exit();
}

if($action=="roll_maintained")
{
	$roll_maintained=return_field_value("fabric_roll_level","variable_settings_production","company_name ='$data' and variable_list=3 and is_deleted=0 and status_active=1");
	if($roll_maintained==1) $roll_maintained=$roll_maintained; else $roll_maintained=0;
	
	echo "document.getElementById('roll_maintained').value 					= '".$roll_maintained."';\n";
	exit();	
}

if($action=="size_popup")
{
  	echo load_html_head_contents("Cut and bundle details","../../../", 1, 1, '','1','');
	extract($_REQUEST);
	
?>
	<script>
	
	var permission='<? echo $permission; ?>';
	var size_wise_repeat_cut_no='<? echo $size_wise_repeat_cut_no; ?>';
	
	function js_set_value( data)
   	{  
		var data=data.split("_");
		document.getElementById('hidden_batch_no').value=data[0];
		document.getElementById('hidden_batch_id').value=data[1];
		parent.emailwindow.hide();
   	}
	   
	function check_size_qty(value1,value2,id)
		{
			var x=id.split('_');
			var value=(value1*1)*(value2*1);
			var lay_value=$("#txt_lay_balance_"+x[3]).val();
			
			if(value>lay_value)
			{
			alert("Marker qty is geater than Lay Balance");
			$("#txt_size_qty_"+x[3]).css({"background-color":"red"});
			}
			else
			{
			$("#txt_size_qty_"+x[3]).css({"background-color":"white"});	
			}
			$("#txt_size_qty_"+x[3]).val(value);
			
			total_size_qty();
			total_size_ration();
		}
		
	function check_sizef_qty(value1,value2,id)
	{
		var x=id.split('_');
		var value=(value1*1)*(value2*1);
		var lay_value=$("#txt_layf_balance_"+x[3]).val()*1;
		
		if(value>lay_value)
		{
			alert("Marker qty is geater than Lay Balance");
			$("#txt_sizef_qty_"+x[3]).css({"background-color":"red"});
		}
		else
		{
			$("#txt_sizef_qty_"+x[3]).css({"background-color":"white"});	
		}
		$("#txt_sizef_qty_"+x[3]).val(value);
		
		var size_id=$("#hidden_sizef_id_"+x[3]).val();
		calculate_total();
		distribute_qnty(size_id, value2);
		total_size_qty();
		total_size_ration();
	}
	
	function distribute_qnty(size_id, size_ratio)
	{
		var row_num=$("#tbl_roll tbody tr").length;
		for(var i=1; i<=row_num; i++)
		{
			var plies=$("#piles_"+i).val()*1;
			var qty=size_ratio*plies;
				
			$("#sqty_"+size_id+"_"+i).val(qty);
		}
	}
	
	function calculate_total()
	{
		var row_num=$("#tbl_size tbody tr").length;
		var ratio_total=0; var qty_total=0;
		for(var i=1; i<=row_num; i++)
		{ 
			ratio_total=ratio_total+$("#txt_sizef_ratio_"+i).val()*1; 
			qty_total=qty_total+$("#txt_sizef_qty_"+i).val()*1; 
		}
		
		$('#total_sizef_ratio').text(ratio_total); 
		$('#total_sizef_qty').text(qty_total); 
	}
		
	function total_size_ration()
	{
		 var row_num=$("#tbl_size_details tbody tr").length;
		 ratio_total=0;
		  for(var i=1; i<=row_num; i++)
		   { 
		      ratio_total+=($("#txt_size_ratio_"+i).val()!='')?$("#txt_size_ratio_"+i).val()*1:0; 
		   }
		 $('#total_size_ratio').text(ratio_total); 
	}


 function total_size_qty()
	 { 
		var row_num=$("#tbl_size_details tbody tr").length;
		var tot_qty=0;
		   for(var i=1; i<=row_num; i++)
		   {
			   tot_qty+=($("#txt_size_qty_"+i).val()!='')?$("#txt_size_qty_"+i).val()*1:0; 
			 /*  if($("#txt_size_ratio_"+i).val()!='')
			   {
				 ratio_total+=$("#txt_size_ratio_"+i).val(); 
			   }*/
		   }
			 $('#total_size_qty').text(tot_qty);
			// $('#total_size_ratio').text(ratio_total);
			 $('#hidden_marker_qty').val(tot_qty);
	 }

function fnc_cut_lay_size_info( operation )
{   
	if(form_validation('txt_bundle_pcs','Pcs Per Bundle')==false)
	{
		return;
	}

	var order_id=<? echo $order_id; ?>;
	var gmt_id=<? echo $cbo_gmt_id; ?>;
	var color_id=<? echo $cbo_color_id; ?>;
	var mst_id=<? echo $mst_id; ?>;
	var dtls_id=<? echo $details_id; ?>;
	var cbo_company_id=<? echo $cbo_company_id; ?>;
	
	var bundle_per_pcs=$("#txt_bundle_pcs").val();
	var to_marker_qty=$("#total_sizef_qty").text();
	var job_id=$("#hidden_update_job_id").val();
	var cut_no=$("#hidden_update_cut_no").val();
	//var roll_data=$("#roll_data").val();	
	
	var row_num=$('#tbl_size_details tbody tr').length;
	var data1="action=save_update_delete_size&operation="+operation+"&row_num="+row_num+"&color_id="+color_id+"&mst_id="+mst_id+"&dtls_id="+dtls_id+"&bundle_per_pcs="+bundle_per_pcs+"&to_marker_qty="+to_marker_qty+"&cbo_company_id="+cbo_company_id+"&job_id="+job_id+"&cut_no="+cut_no+"&order_id="+order_id+"&gmt_id="+gmt_id+"&size_wise_repeat_cut_no="+size_wise_repeat_cut_no;
	 var data2=''; var size_data=''; var max_seq=0; var size_arr=[]; var roll_data='';

	var size_row_num=$('#tbl_size tbody tr').length;
	for(var k=1; k<=size_row_num; k++)
	{
		var seq=$("#txt_bundle_"+k).val()*1;
		if(seq>max_seq) max_seq=seq;
		size_data+=get_submitted_data_string('txt_layf_balance_'+k+'*txt_sizef_ratio_'+k+'*txt_sizef_qty_'+k+'*hidden_sizef_id_'+k+'*txt_bundle_'+k,"../../../",k);
		var size_id=$("#hidden_sizef_id_"+k).val();	
		//size_arr[]=size_id;
		size_arr.push(size_id);
	}
	
	var roll_row_num=$("#tbl_roll tbody tr").length;
	for(var i=1; i<=roll_row_num; i++)
	{
		var barcode_no=0;
		var roll_no=$("#rollNo_"+i).val()*1;
		var roll_id=$("#rollId_"+i).val()*1;
		var roll_wgt=$("#rollWgt_"+i).val()*1;
		var plies=$("#piles_"+i).val()*1;
		
		if(roll_data=="")
		{
			roll_data=barcode_no+"="+roll_no+"="+roll_id+"="+roll_wgt+"="+plies;
		}
		else
		{
			roll_data+="|"+barcode_no+"="+roll_no+"="+roll_id+"="+roll_wgt+"="+plies;
		}
		
		for(var z=0; z<size_arr.length; z++)
		{
			var size_id=size_arr[z];
			var qty=$("#sqty_"+size_id+"_"+i).val();
			roll_data+="="+qty
		}
	}
	
	size_data=size_data+"&size_row_num="+size_row_num+"&max_seq="+max_seq+"&roll_data="+roll_data;	
	
	for(var k=1; k<=row_num; k++)
	{
		data2+=get_submitted_data_string('cboCountryType_'+k+'*cboCountry_'+k+'*txt_lay_balance_'+k+'*txt_size_ratio_'+k+'*txt_size_qty_'+k+'*hidden_size_id_'+k+'*update_size_id_'+k,"../../../",k);
	}
	var data=data1+data2+size_data;
	//alert(size_data);return;
	freeze_window(operation);
	http.open("POST","cut_and_lay_roll_wise_entry_controller.php",true);
	http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	http.send(data);
	http.onreadystatechange = fnc_cut_lay_size_info_reponse;
}

function fnc_cut_lay_size_info_reponse()
{
	if(http.readyState == 4) 
	{
		// release_freezing(); return;
		//alert(http.responseText);
		var reponse=trim(http.responseText).split('**');
	    if(reponse[0]==0 || reponse[0]==1)
		 {
			  if(reponse[0]==0)
				 {
					 $('#msg_box_popp').fadeTo(100,1,function() //start fading the messagebox
					 {
						$('#msg_box_popp').html("Data Save Sussessfully").removeClass('messagebox').addClass('messagebox_error').fadeOut(5500);
					 });
				 }
			 if(reponse[0]==1)
				 {
					 $('#msg_box_popp').fadeTo(100,1,function() //start fading the messagebox
					 {
						$('#msg_box_popp').html("Data Update Sussessfully").removeClass('messagebox').addClass('messagebox_error').fadeOut(5500);
					 });
				 }
			
			show_list_view(reponse[1]+'**'+reponse[2]+'**'+reponse[3]+'**'+reponse[7],'show_bundle_list_view','search_div','cut_and_lay_roll_wise_entry_controller','setFilterGrid("list_view",-1)');
			var update_size_id=reponse[3].split('_');
			$("#hidden_plant_qty").val(reponse[4]);
			$("#hidden_total_marker").val(reponse[5]);
			$("#hidden_lay_balance").val(reponse[6]);
			if(reponse[7]==1)
			{
				var update_data=reponse[3].split(',');
				var dtlsId_array = new Array();
				for(var k=0; k<update_data.length; k++)
				{
					var datas=update_data[k].split("__");
					var index=datas[1]+datas[2]+datas[3];
					dtlsId_array[index] = datas[0]+"**"+datas[4];
				}
				
				var row_num=$('#tbl_size_details tbody tr').length;
				for(var i=1;i<=row_num;i++)
				{
					var cboCountryType=	$("#cboCountryType_"+i).val();
					var cboCountry=	$("#cboCountry_"+i).val();
					var hidden_size_id=	$("#hidden_size_id_"+i).val();
					var index=cboCountryType+cboCountry+hidden_size_id;
					var dtls_id=''; var sequence_no='';
					if(dtlsId_array[index])
					{
						var datas=dtlsId_array[index].split("**");
						dtls_id=datas[0];
						sequence_no=datas[1];
					}
					$('#update_size_id_'+i).val(dtls_id);	
					$('#txt_bundle_'+i).val(sequence_no);	
				}
			}
			else
			{
				for(var i=1;i<=update_size_id.length;i++)
				{
					$('#update_size_id_'+i).val(update_size_id[i-1]);	
				}
			}
			set_button_status(1, permission, 'fnc_cut_lay_size_info',1,1);
		 }
		 if(reponse[0]==15)
		   {
			 alert("No Data Found");
		   }
		  if(reponse[0]==200)
		    {
				alert("Update Restricted.This information found in Cutting Qc Page Which System Id "+reponse[3]+".");
				//show_list_view(reponse[1]+'**'+reponse[2]+'**'+reponse[3],'show_bundle_list_view','search_div','cut_and_lay_roll_wise_entry_controller','setFilterGrid("list_view",-1)');
		   }
		     if(reponse[0]==201)
		    {
				alert("Save Restricted.This information found in Cutting Qc Page Which System Id "+reponse[3]+".");
				//show_list_view(reponse[1]+'**'+reponse[2]+'**'+reponse[3],'show_bundle_list_view','search_div','cut_and_lay_roll_wise_entry_controller','setFilterGrid("list_view",-1)');
		   }
		 release_freezing();
	}
} 

function sequence_duplication_check(row_id)
{
	var row_num=$('#tbl_size_details tbody tr').length;
	var sequence_no=$('#txt_bundle_'+row_id).val();

	if(sequence_no*1>0)
	{
		for(var j=1; j<=row_num; j++)
		{
			if(j==row_id)
			{
				continue;
			}
			else
			{
				var sequence_no_check=$('#txt_bundle_'+j).val();	
	
				if(sequence_no==sequence_no_check)
				{
					alert("Duplicate Sequence No.");
					$('#txt_bundle_'+row_id).val('');
					return;
				}
			}
		}
	}
}

function clear_size_form()
	{
		$("#txt_bundle_pcs").val('');
		var row_num=$('#tbl_size_details tbody tr').length;
		for(var i=1;i<=row_num;i++)
		{
		$('#txt_size_ratio_'+i).val('');
		$('#txt_size_qty_'+i).val('');
		$('#txt_bundle_'+i).val('');
		}
		
	}

function size_popup_close(id,marker,plan,tomarker,lay_balance)
	{
		var pass_string=id+"**"+marker+"**"+plan+"**"+tomarker+"**"+lay_balance;
	
		document.getElementById('hidden_marker_no_x').value=pass_string;
	  	parent.emailwindow.hide();
	}
	
	
function fnc_print_bundle()
	{
	  var report_title="Cut and Lay bundle ";
	   print_report(<? echo $cbo_company_id; ?>+'*'+<? echo $mst_id; ?>+'*'+<? echo $details_id; ?>+'*'+report_title  , "cut_lay_bundle_print", "cut_and_lay_roll_wise_entry_controller")
		
	}
	
	function check_all_report()
	{
		$("input[name=chk_bundle]").each(function(index, element) { 
				
				if( $('#check_all').prop('checked')==true) 
		 			$(this).attr('checked','true');
				else
					$(this).removeAttr('checked');
		});
	}

	function fnc_bundle_report(column_list)
	{
		var data="";
		var error=1;
		$("input[name=chk_bundle]").each(function(index, element) {
			if( $(this).prop('checked')==true)
			{
				
				error=0;
				var idd=$(this).attr('id').split("_");
				if(data=="") data=$('#hiddenid_'+idd[2] ).val(); else data=data+","+$('#hiddenid_'+idd[2] ).val();
			}
		});
	
		if( error==1 )
		{
			alert('No data selected');
			return;
		}
		var job_id=$("#hidden_update_job_id").val();
		data=data+"***"+job_id+'***'+<? echo $mst_id; ?>+'***'+<? echo $details_id; ?>+'***'+<? echo $cbo_gmt_id; ?>+'***'+<? echo $cbo_color_id; ?>+'***'+<? echo $order_id; ?>;
	
		if(column_list==6)
		{
		var url=return_ajax_request_value(data, "print_report_bundle_barcode", "cut_and_lay_roll_wise_entry_controller");
		window.open(url,"##");
		}
		else
		{
		var url=return_ajax_request_value(data, "print_report_bundle_barcode_eight", "cut_and_lay_roll_wise_entry_controller");
		
		window.open(url,"##");	
		}
		
	}
	
	
	function fnc_bundle_report_eight()
	{
		var data="";
		var error=1;
		$("input[name=chk_bundle]").each(function(index, element) {
			if( $(this).prop('checked')==true)
			{
				
				error=0;
				var idd=$(this).attr('id').split("_");
				if(data=="") data=$('#hiddenid_'+idd[2] ).val(); else data=data+","+$('#hiddenid_'+idd[2] ).val();
			}
		});
	
		if( error==1 )
		{
			alert('No data selected');
			return;
		}
		var job_id=$("#hidden_update_job_id").val();
		data=data+"***"+job_id+'***'+<? echo $mst_id; ?>+'***'+<? echo $details_id; ?>+'***'+<? echo $cbo_gmt_id; ?>+'***'+<? echo $cbo_color_id; ?>+'***'+<? echo $order_id; ?>;
		
		var title = 'Search Job No';	
		var page_link = 'cut_and_lay_roll_wise_entry_controller.php?data='+data+'&action=print_report_bundle_barcode_eight';
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=270px,height=250px,center=1,resize=0,scrolling=0','../../');
		emailwindow.onclose=function()
		 {
			var theform=this.contentDoc.forms[0]; 
			var prodID=this.contentDoc.getElementById("txt_selected_id").value;
			data=data+'***'+prodID;
			var url=return_ajax_request_value(data, "print_barcode_eitht", "cut_and_lay_roll_wise_entry_controller");
			window.open(url,"##");	
		 }

		//var url=return_ajax_request_value(data, "print_report_bundle_barcode", "cut_and_lay_roll_wise_entry_controller");
		//window.open(url,"##");
		
		
	}
	
	function fnc_send_printer_text()
	{
		var data="";
		var error=1;
		$("input[name=chk_bundle]").each(function(index, element) {
			if( $(this).prop('checked')==true)
			{
				
				error=0;
				var idd=$(this).attr('id').split("_");
				if(data=="") data=$('#hiddenid_'+idd[2] ).val(); else data=data+","+$('#hiddenid_'+idd[2] ).val();
			}
		});
	
		if( error==1 )
		{
			alert('No data selected');
			return;
		}
		var job_id=$("#hidden_update_job_id").val();
		data=data+"***"+job_id+'***'+<? echo $mst_id; ?>+'***'+<? echo $details_id; ?>+'***'+<? echo $cbo_gmt_id; ?>+'***'+<? echo $cbo_color_id; ?>+'***'+<? echo $order_id; ?>;
		var url=return_ajax_request_value(data, "report_bundle_text_file", "cut_and_lay_roll_wise_entry_controller");
	
	    window.open(url+".zip","##");
		
		
	}
function fnc_addRow(actual_id,i)
{ 
	var row_num=$('#trBundleListSave tr').length;
	row_num++;
	var clone= $("#trBundleListSave_"+actual_id).clone();
	clone.attr({
		id: "trBundleListSave_"+ row_num,
	});
	
	clone.find("input,select").each(function(){
		  
	$(this).attr({ 
	  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ row_num },
	  'name': function(_, name) { return name },
	  'value': function(_, value) { return value }              
	});
	 
	}).end();
	
	$("#trBundleListSave_"+i).after(clone);
	$('#addButton_'+actual_id).removeAttr("onclick").attr("onclick","fnc_addRow("+actual_id+","+row_num+");");
	//$('#bundleSizeQty_'+row_num).removeAttr("onKeyUp").attr("onKeyUp","bundle_calclution("+actual_id+","+row_num+");");

	//=================================================================================================================
	$('#addButton_'+row_num).removeAttr("onclick").attr("onclick","delete_bundle_row("+actual_id+","+row_num+");");
	$("#addButton_"+row_num).val('-');
	//===================================================================================================================
	$("#hiddenExtraTr_"+actual_id).val($("#hiddenExtraTr_"+actual_id).val()+"**"+row_num);
	$("#bundleSizeQty_"+actual_id).attr("disabled",false);
    $("#bundleSizeQty_"+row_num).attr("disabled",false);
    $("#bundleNo_"+row_num).attr("disabled",false);
	$("#bundleSizeQty_"+row_num).val('');
	$("#serialNo_"+row_num).html('');
	$("#bundleNo_"+row_num).val($("#bundleNo_"+actual_id).val()+"/");
	serial_rearrange();
}
function delete_bundle_row(actual_id,rowNo) 
{ 
		
		  var total_add_id=$("#hiddenExtraTr_"+actual_id).val();
		 // alert(total_add_id);
		  var id_arr=total_add_id.split("**")
		
		  id_arr.splice(id_arr.indexOf(rowNo), 1);
		 // alert(id_arr.length)
		  if( id_arr.length==1)  $('#addButton_'+actual_id).removeAttr("onclick").attr("onclick","fnc_addRow("+actual_id+","+actual_id+");");
		  var new_id=id_arr.join("**");
		  $("#hiddenExtraTr_"+actual_id).val(new_id);
		//alert( $("#hiddenExtraTr_"+actual_id).val())
		  $("#trBundleListSave_"+rowNo).remove();
		  serial_rearrange();
		  bundle_calclution();
	  }
	  
function serial_rearrange()
{
	var k=1; 
	$("#tbl_bundle_list_save").find('tbody tr').each(function()
	 {
		$(this).find('input[name="sirialNo[]"]').val(k);
		//alert(k)
		k++;
	
	});
}

function fnc_updateRow(id_row)
{
	$("#bundleSizeQty_"+id_row).attr("disabled",false);
	$("#sizeName_"+id_row).attr("disabled",false);
	$("#cboCountryB_"+id_row).removeAttr("disabled","disabled");
	$("#hiddenUpdateFlag_"+id_row).val(6);
}
  
function fnc_rearrange_rmg (id_num)
{
	var s=0;
	var first_rmg=$("#rmgNoStart_1").val();
	var last_rmg=0;
	var bundle_qty=0;
	$("#tbl_bundle_list_save").find('tbody tr').each(function()
	 {
		  bundle_qty=$(this).find('input[name="bundleSizeQty[]"]').val();
		 
		 if(s==0) 
			 {
				 $(this).find('input[name="rmgNoEnd[]"]').val(parseInt(bundle_qty)+parseInt(first_rmg)-1);
				  last_rmg=parseInt(bundle_qty)+parseInt(first_rmg)-1;
			 }
		 else
			 {
				 
				$(this).find('input[name="rmgNoStart[]"]').val(parseInt(last_rmg)+1);
				last_rmg=parseInt(last_rmg)+parseInt(bundle_qty); 
				$(this).find('input[name="rmgNoEnd[]"]').val(parseInt(last_rmg));
			 }
		s++;
	});
}

//function bundle_calclution(actual_id,row_id)
function bundle_calclution()
{
	if(size_wise_repeat_cut_no==1)
	{
		var rmg_no_arr=[];
		$("#tbl_bundle_list_save").find('tbody tr').each(function()
		{
			var bundle_from=parseInt($(this).find('input[name="rmgNoStart[]"]').val());
			//var bundle_size_id=parseInt($(this).find('select[name="sizeName[]"]').val());
			var cboCountry=parseInt($(this).find('select[name="cboCountryB[]"]').val());
			var bundle_size_id=parseInt($(this).find('input[name="hiddenSizeId[]"]').val());
			
			//var index=cboCountry+"."+bundle_size_id;
			var index=bundle_size_id;
			if(rmg_no_arr[index]!=undefined)
			{
				if(rmg_no_arr[index]>bundle_from)
				{
					rmg_no_arr[index]=bundle_from;
				}
			}
			else
			{
				rmg_no_arr[index]=bundle_from;
			}
			
			/*
			if( country_arr[cboCountry]!=undefined )
			{
				if( rmg_no_arr[cboCountry]!=undefined )
				{
					if(rmg_no_arr[cboCountry][bundle_size_id]!=undefined)
					{
						if(rmg_no_arr[cboCountry][bundle_size_id]>bundle_from)
						{
							rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
						}
					}
					else
					{
						
						rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
						alert(rmg_no_arr[cboCountry][bundle_size_id])
					}
					
				}
				else
				{
					rmg_no_arr[cboCountry]=cboCountry;
					//var rmg_no_arr[cboCountry]=new Array();
					//var rmg_no_arr[cboCountry]=new Array;
				}
				
			}
			else
			{
				country_arr[cboCountry]=cboCountry;
			}*/
			
			/*if( country_arr[cboCountry]!=undefined )
			{
				var check_country=country_arr[cboCountry]; 
				if( rmg_no_arr[cboCountry]!=undefined )
				{
					if(rmg_no_arr[cboCountry][bundle_size_id]!=undefined)
					{
						if(rmg_no_arr[cboCountry][bundle_size_id]>bundle_from)
						{
							rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
						}
					}
					else
					{
						rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
					}
						
					
				}
				else
				{
					alert(cboCountry);
					var rmg_no_arr[cboCountry]=[];
					//rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
				}
			}
			else
			{
				country_arr[cboCountry]=cboCountry;
				 if(rmg_no_arr[cboCountry][bundle_size_id]!=undefined)
				{
					if(rmg_no_arr[cboCountry][bundle_size_id]>bundle_from)
					{
						rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
					}
				}
				else
				{
					rmg_no_arr[cboCountry][bundle_size_id]=bundle_from;
				}
			}*/
		});
		
		$("#tbl_bundle_list_save").find('tbody tr').each(function()
		{
			var bundle_from=parseInt($(this).find('input[name="rmgNoStart[]"]').val());
			var bundle_size_id=parseInt($(this).find('select[name="sizeName[]"]').val());
			var cboCountry=parseInt($(this).find('select[name="cboCountryB[]"]').val());
			var qty=$(this).find('input[name="bundleSizeQty[]"]').val()*1;
			
			//var index=cboCountry+"."+bundle_size_id;
			var index=bundle_size_id;
			var from=rmg_no_arr[index];
			var to=rmg_no_arr[index]*1+qty*1-1;
			rmg_no_arr[index]+=qty*1;
			
			$(this).find('input[name="rmgNoStart[]"]').val(from);
			$(this).find('input[name="rmgNoEnd[]"]').val(to);
		});
	}
	else
	{
		var min_rmg_no=0; 
		$("#tbl_bundle_list_save").find('tbody tr').each(function()
		{
			var bundle_from=parseInt($(this).find('input[name="rmgNoStart[]"]').val());
			if(min_rmg_no==0) 
			{
				min_rmg_no=bundle_from;
			}
			else
			{
				if(min_rmg_no*1>bundle_from)
				{
					min_rmg_no=bundle_from;
				}
			}
		});
		
		$("#tbl_bundle_list_save").find('tbody tr').each(function()
		{
			var qty=$(this).find('input[name="bundleSizeQty[]"]').val()*1;
			var from=min_rmg_no;
			var to=min_rmg_no*1+qty*1-1;
			min_rmg_no+=qty*1;
			
			$(this).find('input[name="rmgNoStart[]"]').val(from);
			$(this).find('input[name="rmgNoEnd[]"]').val(to);
		});
	}
	
}
//**********************************************bundle update *****************************************************************************************
  
function fnc_cut_lay_bundle_info(operation) 
{ 
		if(operation==2)
		{
			show_msg('13');
			return;
		}
		var dataString_bundle="";  
		var j=0; var z=0; var tot_row=0; var sl=0; var error=0;
		
		$("#tbl_bundle_list_save").find('tbody tr').each(function()
		 {
			var bundle_no=($(this).find('input[name="bundleNo[]"]').val()).match("/");
			if(bundle_no=="/")
			{
				 var bundle_break=($(this).find('input[name="bundleNo[]"]').val()).split('/');
				 if(bundle_break[1]=="")
				 {
				  $(this).find('input[name="bundleNo[]"]').css({"background-color":"red"});
				  error=1;
				 }
			}
			var bundle_size_qty=$(this).find('input[name="bundleSizeQty[]"]').val();
		    if(bundle_size_qty<=0 || bundle_size_qty=="")
			{
		    $(this).find('input[name="bundleSizeQty[]"]').css({"background-color":"red"});
			error=1;
			}
			sl++;
		});
		
		if(error==1) { return;}
		
		$("#tbl_bundle_list_save").find('tbody tr').each(function()
		 {
			var bundle_no=$(this).find('input[name="bundleNo[]"]').val();
			var bundle_size_qty=$(this).find('input[name="bundleSizeQty[]"]').val();
			var bundle_from=$(this).find('input[name="rmgNoStart[]"]').val();
			var bundle_to=$(this).find('input[name="rmgNoEnd[]"]').val();
			var bundle_size_id=$(this).find('select[name="sizeName[]"]').val();
			var hidden_size_id=$(this).find('input[name="hiddenSizeId[]"]').val();
			var hidden_size_qty=$(this).find('input[name="hiddenSizeQty[]"]').val();
			var hidden_update_flag=$(this).find('input[name="hiddenUpdateFlag[]"]').val();
			var hiddenUpdateValue=$(this).find('input[name="hiddenUpdateValue[]"]').val();
			var rollNo=$(this).find('input[name="rollNo[]"]').val();
			var rollId=$(this).find('input[name="rollId[]"]').val();
			
			var hiddenCountryType=$(this).find('input[name="hiddenCountryTypeB[]"]').val();
			var cboCountry=$(this).find('select[name="cboCountryB[]"]').val();
			var hiddenCountry=$(this).find('input[name="hiddenCountryB[]"]').val();
			
			j++;
			tot_row++;
			dataString_bundle+='&txtBundleNo_' + j + '=' + bundle_no + '&txtBundleQty_' + j + '=' + bundle_size_qty + '&txtBundleFrom_' + j + '=' + bundle_from+ '&txtBundleTo_' + j + '=' + bundle_to+ '&txtSizeId_' + j + '=' + bundle_size_id+ '&txtHiddenSizeId_' + j + '=' + hidden_size_id+ '&hiddenSizeqty_' + j + '=' + hidden_size_qty+ '&hiddenUpdateFlag_' + j + '=' + hidden_update_flag+'&hiddenUpdateValue_' + j + '=' + hiddenUpdateValue+'&hiddenCountryType_' + j + '=' + hiddenCountryType+'&hiddenCountry_' + j + '=' + hiddenCountry+'&cboCountry_' + j + '=' + cboCountry +'&rollNo_' + j + '=' + rollNo +'&rollId_' + j + '=' + rollId;
		});
		

		var bundle_mst_id=$("#hidden_mst_id").val();
		var bundle_dtls_id=$("#hidden_detls_id").val();
		//alert(bundle_dtls_id);return;
		var hidden_cutting_no=$("#hidden_cutting_no").val();
		var data="action=save_update_delete_bundle&operation="+operation+'&tot_row='+tot_row+'&bundle_dtls_id='+bundle_dtls_id+'&bundle_mst_id='+bundle_mst_id+dataString_bundle+'&hidden_cutting_no='+hidden_cutting_no;
		//alert(data);return;hidden_cutting_no
		freeze_window(operation);
		http.open("POST","cut_and_lay_roll_wise_entry_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange =fnc_cut_lay_bundle_reply_info;
}

function fnc_cut_lay_bundle_reply_info()
{
	if(http.readyState == 4) 
	{
		var reponse=trim(http.responseText).split('**');	
			
		show_msg(trim(reponse[0]));
		
		if((reponse[0]==0 || reponse[0]==1))
		{
			$('#msg_box_popp').fadeTo(100,1,function() //start fading the messagebox
					 {
						$('#msg_box_popp').html("Data Update  Sussessfully").removeClass('messagebox').addClass('messagebox_error').fadeOut(5500);
					 });
			set_button_status(1, permission, 'fnc_cut_lay_bundle_info',2);	
			show_list_view(reponse[1]+'**'+reponse[2]+'**'+reponse[3],'show_bundle_list_view','search_div','cut_and_lay_roll_wise_entry_controller','setFilterGrid("list_view",-1)');
		}
		release_freezing();	
	}
}

function fnc_adjust_ratio(id)
{
	r=confirm("If You Want to Edit Size Ratio ,Please Adjust Carefully According to Size and Country of Your Own Responsibility");	
	if(r==false)
	{
		return;	
	}
	else
	{
		$("#txt_size_ratio_"+id).removeAttr('disabled','disabled');
		$("#txt_size_qty_"+id).removeAttr('readonly','readonly');
	}
}

function fnc_rollWiseSizeQty()
{
	var size_row_num=$('#tbl_size tbody tr').length;
	var size_data='';
	for(var k=1; k<=size_row_num; k++)
	{
		var hidden_sizef_id=$("#hidden_sizef_id_"+k).val();
		var txt_sizef_ratio=$("#txt_sizef_ratio_"+k).val();
		
		if(size_data=="") 
		{
			size_data=hidden_sizef_id+"_"+txt_sizef_ratio;
		}
		else
		{
			size_data+="|"+hidden_sizef_id+"_"+txt_sizef_ratio;
		}
	}
	
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe','cut_and_lay_roll_wise_entry_controller.php?rollData='+'<? echo $rollData; ?>'+'&size_data='+size_data+'&action=rollSize_popup','Roll Popup', 'width=680px,height=300px,center=1,resize=1,scrolling=0','../../')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
		var roll_data=this.contentDoc.getElementById("hidden_roll_data").value; //Barcode Nos
		$("#roll_data").val(roll_data);
	}
}
</script>

</head>
<body onLoad="set_hotkey()">
<div id="msg_box_popp" style=" height:15px; width:200px;  position:relative; left:250px "></div>
	<div align="center" style="width:100%; overflow-y:hidden; position:absolute; top:5px;">
		<input type="hidden" id="hidden_cutting_no" name="hidden_cutting_no" value="<? echo $cutting_no; ?>" />
		<? 
			echo load_freeze_divs ("../../../",$permission); 
			$color_name=$color_arr[$cbo_color_id]; 
			$country_arr=return_library_array( "select id, country_name from lib_country",'id','country_name'); 
			$sql_bundle=return_field_value("max(size_qty) as size_qty","ppl_cut_lay_bundle","mst_id =$mst_id AND dtls_id =$details_id ","size_qty");  
		?>
        <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <fieldset style="width:450px;">
                <table cellpadding="0" cellspacing="0" width="450" class="" id="tbl_bundle_size">
                    <thead>
                        <tr>
                            <td><strong>Color</strong></td>
                            <td>
                                <input type="text" style="width:80px" class="text_boxes"  name="txt_show_color" id="txt_show_color" value="<? echo $color_name; ?>" readonly/>
                                <input type="hidden" id="hidden_update_job_id" name="hidden_update_job_id" value="<? echo $job_id; ?>"/>
                                <input type="hidden" id="hidden_update_cut_no" name="hidden_update_cut_no" value="<? echo $cutting_no; ?>"/>
                            </td>
                            <td><strong>Plies</strong></td>
                            <td>
                                <input type="text" style="width:80px" class="text_boxes" name="txt_search_common" id="txt_search_common" value="<?php echo $txt_piles;?>" readonly/>
                            </td>
                            <td class="must_entry_caption"><strong>Pcs Per Bundle</strong></td>
                            <td><input type="text" style="width:50px" class="text_boxes_numeric"  name="txt_bundle_pcs" id="txt_bundle_pcs" value="<? echo $sql_bundle; ?>" /></td>
                        </tr>
                    </thead>
                </table>
            </fieldset>
            <br/>
            <fieldset style="width:800px;">
            <?
				$po_country_array=array();
                $sql_query=sql_select("select country_type, country_id, size_number_id, plan_cut_qnty, country_ship_date from wo_po_color_size_breakdown where item_number_id=$cbo_gmt_id and po_break_down_id=$order_id and color_number_id=$cbo_color_id and status_active=1 and is_deleted=0 order by country_ship_date, country_type, id");
                $size_details=array(); $sizeId_arr=array(); $shipDate_arr=array();
                foreach($sql_query as $row)
                {
                    //if($row[csf('country_type')]==1) $country_id=0; else $country_id=$row[csf('country_id')];
                    $country_id=$row[csf('country_id')];
                    $size_details[$row[csf('country_type')]][$country_id][$row[csf('size_number_id')]]+=$row[csf("plan_cut_qnty")];
                    $sizeId_arr[$row[csf('size_number_id')]]+=$row[csf("plan_cut_qnty")];
                    $shipDate_arr[$row[csf('country_type')]][$country_id]=$row[csf("country_ship_date")];
					$po_country_array[$country_id]=$country_arr[$country_id];
                }
                
                $size_wise_arr=array();
                $sizeWiseData=sql_select("select size_ratio, size_id, marker_qty, bundle_sequence from ppl_cut_lay_size_dtls where mst_id=".$mst_id." and dtls_id=".$details_id." and status_active=1");
                foreach($sizeWiseData as $value)
                {
                    $size_wise_arr[$value[csf('size_id')]]['ratio']=$value[csf('size_ratio')];
                    $size_wise_arr[$value[csf('size_id')]]['marker_qty']=$value[csf('marker_qty')];
					$size_wise_arr[$value[csf('size_id')]]['seq']=$value[csf('bundle_sequence')];
                }
                
                $sizeDaraArr=array();
                $sizeData=sql_select("select a.id, a.size_ratio, a.size_id, a.marker_qty, a.bundle_sequence, a.country_type, a.country_id from ppl_cut_lay_size a where a.mst_id=".$mst_id." and a.dtls_id=".$details_id." and a.status_active=1");
                if(count($sizeData)>0)
                {
                    $is_update=1;
                    foreach($sizeData as $value)
                    {
                        $sizeDaraArr[$value[csf('country_type')]][$value[csf('country_id')]][$value[csf('size_id')]]=$value[csf('size_ratio')]."**".$value[csf('marker_qty')]."**".$value[csf('bundle_sequence')]."**".$value[csf('id')];	
                    }
                }
                else
                {
                    $is_update=0;
                }

                $lay_bl_qty_arr=array();
                $lay_blData=sql_select("select sum(a.marker_qty) as marker_qty, a.country_type, a.country_id, a.size_id from ppl_cut_lay_size a, ppl_cut_lay_dtls b where b.id=a.dtls_id and b.order_id=$order_id and b.gmt_item_id=$cbo_gmt_id and a.color_id=$cbo_color_id and a.status_active=1 group by a.country_type,a.country_id, a.size_id");
                foreach($lay_blData as $value)
                {
                    $lay_bl_qty_arr[$value[csf('country_type')]][$value[csf('country_id')]][$value[csf('size_id')]]=$value[csf('marker_qty')];
                    $lay_bl_qty_size_arr[$value[csf('size_id')]]+=$value[csf('marker_qty')];
                }
                ?>
                <table cellpadding="0" cellspacing="0" width="370" id="tbl_size">
                    <thead class="form_table_header">
                        <th>Size</th>
                        <th>Lay Balance</th>
                        <th>Size Ratio</th>
                        <th>Size Qty.</th>
                        <th>Bundle Priority</th>
                    </thead>
                    <tbody>
                    <?
                        $i=1; $total_layf_balance=0; $total_markerf_qty=0; $total_sizef_ratio=0; $sizeDataArray=array();
                        foreach($sizeId_arr as $size_id=>$plan_cut_qty)
                        {
                            $lay_balance=$plan_cut_qty-$lay_bl_qty_size_arr[$size_id]+$size_wise_arr[$size_id]['marker_qty'];
                            $total_layf_balance+=$lay_balance;
                            $data=explode("**",$sizeDaraArr[$country_type_id][$country_id][$size_id]);
                            $total_markerf_qty+=$size_wise_arr[$size_id]['marker_qty'];
                            $total_sizef_ratio+=$size_wise_arr[$size_id]['ratio'];
							
							$sizeDataArray[$size_id]=$size_wise_arr[$size_id]['ratio'];
                        ?>
                            <tr id="size_<? echo $i; ?>">
                                <td align="center">	
                                      <input type="text" style="width:80px" class="text_boxes" name="txt_sizef_<? echo $i; ?>" id="txt_sizef_<? echo $i; ?>" value="<? echo $size_arr[$size_id]; ?>"  readonly/>
                                      <input type="hidden" id="hidden_sizef_id_<? echo $i; ?>" name="hidden_sizef_id_<? echo $i; ?>" value="<? echo $size_id; ?>">
                                </td>                 
                                <td align="center">				
                                    <input type="text" style="width:80px" class="text_boxes_numeric"  name="txt_layf_balance_<? echo $i; ?>" id="txt_layf_balance_<? echo $i; ?>"  value="<? echo $lay_balance; ?>" />
                                </td> 
                                <td align="center">				
                                    <input type="text" style="width:80px" class="text_boxes_numeric" onKeyUp="check_sizef_qty(<? echo $txt_piles; ?>,this.value,this.id)" name="txt_sizef_ratio_<? echo $i; ?>" id="txt_sizef_ratio_<? echo $i; ?>" value="<? echo $size_wise_arr[$size_id]['ratio']; ?>" />	
                                </td>
                                <td align="center">				
                                    <input type="text" style="width:80px" class="text_boxes_numeric" name="txt_sizef_qty_<? echo $i; ?>" id="txt_sizef_qty_<? echo $i; ?>"  value="<? echo $size_wise_arr[$size_id]['marker_qty']; ?>" readonly />	
                                </td>
                                 <td align="center">				
                                    <input type="text" style="width:40px" class="text_boxes_numeric" name="txt_bundle_<? echo $i; ?>" id="txt_bundle_<? echo $i; ?>" onKeyUp="sequence_duplication_check(<? echo $i; ?>)" value="<? echo $size_wise_arr[$size_id]['seq']; ?>" />	
                                </td>
                            </tr>
                        <?
                            $i++;
                        }
						
						/*$allData=''; $rollId_arr=array(); $x=1;
						$sql_roll="select a.roll_id, a.roll_no, a.roll_wgt, a.plies, a.size_id, a.size_qty, b.barcode_no from ppl_cut_lay_roll_dtls a, pro_roll_details b where a.roll_id=b.id and a.mst_id=".$mst_id." and a.dtls_id=".$details_id." and a.status_active=1 order by a.roll_id";
						$rollDataArr=sql_select($sql_roll);
						foreach($rollDataArr as $rollRow)
						{
							if(!in_array($rollRow[csf('roll_id')],$rollId_arr))
							{
								if($x!=1)
								{
									$allData.="**";
								}
								$allData.=$rollRow[csf('barcode_no')]."=".$rollRow[csf('roll_no')]."=".$rollRow[csf('roll_id')]."=".$rollRow[csf('roll_wgt')]."=".$rollRow[csf('plies')];
								$rollId_arr[]=$rollRow[csf('roll_id')];
							}
							$allData.="=".$rollRow[csf('size_qty')];
							$x++;
						}
						
						if($allData=="") $allData=$rollData;*/
						$allData=$rollData;
                    ?>
                    </tbody>
                    <tfoot>
                        <tr class="form_table_header">
                            <th>Total</th>
                            <th align="right"><? echo $total_layf_balance; ?></th>
                            <th id="total_sizef_ratio" align="right"><? echo $total_sizef_ratio; ?></th>
                            <th id="total_sizef_qty" align="right"><? echo $total_markerf_qty; ?>
                            <input type='hidden' id="hidden_size_marker_qty" name="hidden_size_marker_qty" value="<? echo $total_markerf_qty; ?>"/></th>
                            <th><input type='hidden' id="roll_data" name="roll_data" value="<? //echo chop($allData,'|'); ?>"/></th>
                        </tr>
                    </tfoot>
                </table>
                <br>
                <div>
                	<!--<input type="button" style="width:150px" value="Roll Wise Size Qty" name="btn" id="btn" class="formbuttonplasminus" onClick="fnc_rollWiseSizeQty();"/>-->
                    <fieldset style="width:780px">
                    <legend>Roll Wise Size Qty</legend>
                    	<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="770" id="tbl_roll">
                            <thead>
                                <th width="60">Roll No</th>
                                <th width="70">Roll Wgt.</th>
                                <th width="60">Plies</th>
                                <?
                                foreach($sizeDataArray as $key=>$value)
                                {
                                    echo '<th>'.$size_arr[$key].'</th>';
                                } 
                                ?>
                            </thead>
                           	<?  
								$i=1; $rollDatas=explode("**",$allData);
								foreach($rollDatas as $data)
								{
                                    $datas=explode("=",$data);
                                    if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
                                    ?>
                                    <tr bgcolor="<? echo $bgcolor; ?>"> 
                                        <td>
                                            <input type="text" id="rollNo_<? echo $i;?>" name="rollNo[]" style="width:50px" class="text_boxes_numeric" value="<? echo $datas[1]; ?>" disabled>
                                            <input type="hidden" id="rollId_<? echo $i; ?>" name="rollId[]" value="<? echo $datas[2]; ?>">
                                        </td>
                                        <td><input type="text" id="rollWgt_<? echo $i; ?>" name="rollWgt[]" style="width:60px" class="text_boxes_numeric" value="<? echo $datas[3]; ?>" disabled></td>
                                        <td><input type="text" id="piles_<? echo $i; ?>" name="piles[]" style="width:50px" class="text_boxes_numeric" value="<? echo $datas[4]; ?>" disabled></td>
                                        <?
                                        foreach($sizeDataArray as $key=>$value)
                                        {
                                        ?>
                                            <td align="center"><input type="text" id="sqty_<? echo $key."_".$i; ?>" name="sqty[]" style="width:50px" class="text_boxes_numeric" value="<? if($value*$datas[4]>0) echo $value*$datas[4]; ?>" disabled></td>
                                        <?
                                        } 
                                        ?>
                                    </tr>
                                    <? 
                                    $i++;
                                } 
                        	?>
                        </table>
                        <table>
                        	<tr>
                                <td align="center" valign="middle" colspan="5" >
                                    <? echo load_submit_buttons( $permission, "fnc_cut_lay_size_info", $is_update,0,"clear_size_form()",1);?>
                                </td>
                            </tr>
                            <tr>
                                <td align="center"  colspan="7" >
                                    <input type="button" id="close_size_id" name="close_size_id"  class="formbutton"  style="width:50px" onClick="size_popup_close(<? echo $size; ?>,$('#hidden_marker_qty').val(),$('#hidden_plant_qty').val(),$('#hidden_total_marker').val(),$('#hidden_lay_balance').val())" value="Close"/>
                                    <input type="button" id="btn_print" name="btn_print" value=" Bundle List" class="formbutton" onClick="fnc_print_bundle()"/>
                                    <input type="button" id="btn_bundle_stiker" name="btn_bundle_stiker" value="Bundle Sticker 6/page" class="formbutton" onClick="fnc_bundle_report(6)"/>
                                    <input type="button" id="btn_bundle_stiker" name="btn_bundle_stiker" value="Bundle Sticker 8/page" class="formbutton" onClick="fnc_bundle_report_eight()"/>
                                    <input type="button" id="btn_send_to_printer" name="btn_send_to_printer" value="Send To Printer" class="formbutton" onClick="fnc_send_printer_text()"/>
                                    <input type='hidden' id="hidden_marker_no_x" name="hidden_marker_no_x"  />
                                    <input type='hidden' id="hidden_total_marker" name="hidden_total_marker"  />
                                    <input type='hidden' id="hidden_lay_balance" name="hidden_lay_balance"  />
                                    <input type='hidden' id="hidden_plant_qty" name="hidden_plant_qty"  />
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                </div>
                <br>
                <h3 align="left" id="accordion_h1" style="width:600px" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel', '')"> +Search Panel</h3>
         		<div id="content_search_panel" style="display:none">  
                    <table cellpadding="0" cellspacing="0" width="600" class="" rules="all" border="1" id="tbl_size_details">
                        <thead class="form_table_header">
                            <th>Country Type</th>
                            <th>Country Name</th>
                            <th>Country Ship. Date</th>
                            <th>Size</th>
                            <th>Lay Balance</th>
                            <th style="display:none">Size Ratio</th>
                            <th style="display:none">Size Qty.</th>
                        </thead>
                        <tbody>
                        <?
                        $i=1; $total_lay_balance=0; $total_marker_qty=0; $total_size_ratio=0;
                        foreach($size_details as $country_type_id=>$country_val)
                        {
                            foreach($country_val as $country_id=>$size_data)
                            {
                                foreach($size_data as $size_id=>$plan_cut_qnty)
                                {
                                    $data=explode("**",$sizeDaraArr[$country_type_id][$country_id][$size_id]);
                                    $lay_balance=$plan_cut_qnty-$lay_bl_qty_arr[$country_type_id][$country_id][$size_id]+$data[1];  
                                    $total_lay_balance+=$lay_balance;
                                    $total_marker_qty+=$data[1];
                                    $total_size_ratio+=$data[0];
                                ?>
                                    <tr class="" id="gsd_<? echo $i; ?>">
                                        <td align="center">	
                                            <?
                                                echo create_drop_down( "cboCountryType_".$i, 100, $country_type,'', 0, '',$country_type_id,'',1); 
                                            ?> 
                                        </td> 
                                        <td align="center">	
                                             <?
                                                echo create_drop_down( "cboCountry_".$i, 100, $country_arr, '', 0, '',$country_id,'',1); 
                                            ?> 
                                        </td>
                                        <td align="center">				
                                            <input type="text" style="width:80px" class="datepicker" name="shipdate_<? echo $i; ?>" id="shipdate_<? echo $i; ?>" value="<? echo change_date_format($shipDate_arr[$country_type_id][$country_id]); ?>" disabled readonly />	
                                        </td> 
                                        <td align="center">	
                                              <input type="text" style="width:80px" class="text_boxes"  name="txt_size_<? echo $i; ?>" id="txt_size_<? echo $i; ?>" value="<? echo $size_arr[$size_id]; ?>" readonly />
                                              <input type="hidden" id="hidden_size_id_<? echo $i; ?>" name="hidden_size_id_<? echo $i; ?>" value="<? echo $size_id; ?>">
                                              <input type="hidden" id="update_size_id_<? echo $i; ?>" name="update_size_id_<? echo $i; ?>" value="<? echo $data[3]; ?>">
                                        </td>                 
                                        <td align="center">				
                                            <input type="text" style="width:80px" class="text_boxes_numeric"  name="txt_lay_balance_<? echo $i; ?>" id="txt_lay_balance_<? echo $i; ?>"  value="<? echo $lay_balance; ?>" readonly />
                                        </td> 
                                        <td align="center" style="display:none">				
                                            <input type="text" style="width:45px" class="text_boxes_numeric" onKeyUp="check_size_qty(<? echo $txt_piles; ?>,this.value,this.id)" name="txt_size_ratio_<? echo $i; ?>" id="txt_size_ratio_<? echo $i; ?>" value="<? echo $data[0]; ?>" disabled  />	
                                        </td>
                                        <td align="center" style="display:none">				
                                            <input type="text" style="width:50px" class="text_boxes_numeric"  name="txt_size_qty_<? echo $i; ?>" id="txt_size_qty_<? echo $i; ?>"  value="<? echo $data[1]; ?>" readonly />	
                                        </td>
                                    </tr>
                                    <?
                                    $i++;
                                }
                            }
                        }
                       ?>
                        </tbody>
                        <tfoot>
                            <tr class="form_table_header">
                                <th colspan="4">Total</th>
                                <th align="right"><? echo $total_lay_balance; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </fieldset>
     	</form>  
        <form name="searchorderfrm_2"  id="searchorderfrm_2" autocomplete="off">    
            <br/>
            <div id="search_div" style="margin-top:10px">
                <?
                $i=1;
                $sql_size_name=sql_select("select size_id from ppl_cut_lay_size where mst_id=".$mst_id." and dtls_id=".$details_id."");
                $size_colour_arr=array();
                foreach($sql_size_name as $asf)
                {
                    $size_colour_arr[$asf[csf("size_id")]]=$size_arr[$asf[csf("size_id")]];	
                }
                $bundle_data=sql_select("select a.id,a.bundle_no,a.size_id,a.number_start,a.number_end,a.size_qty,a.update_flag,a.update_value, a.country_type, a.country_id, a.roll_no, a.roll_id from ppl_cut_lay_bundle a where a.mst_id=".$mst_id." and a.dtls_id=".$details_id." order by a.id ASC");
                if(count($bundle_data)>0)
                {
                ?>
                    <fieldset style="width:800px">
                        <legend>Bundle No and RMG qty details</legend>
                        <table cellpadding="0" cellspacing="0" width="780" rules="all" border="1" class="rpt_table" id="tbl_bundle_list_save">
                            <thead class="form_table_header">
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Bundle</th>
                                <th></th>
                                <th colspan="2">RMG Number</th>
                                <th>
                                    <input type="hidden" id="hidden_mst_id" name="hidden_mst_id" value="<? echo $mst_id; ?>" />  
                                    <input type="hidden" id="hidden_detls_id" name="hidden_detls_id" value="<? echo $details_id; ?>" />
                                </th>
                                <th>Report &nbsp;</th>
                            </thead>
                            <thead class="form_table_header">
                                <th>SL No</th>
                                <th>Country Type</th>
                                <th>Country Name</th>
                                <th rowspan="2">Size</th>
                                <th>Roll No</th>
                                <th>Bundle No</th>
                                <th rowspan="2">Quantity</th>
                                <th>From</th>
                                <th>To</th>
                                <th></th>
                                <th width="60"><input type="checkbox" name="check_all"  id="check_all" onClick="check_all_report()"></th>
                            </thead>
                            <tbody id="trBundleListSave">
                            <?
                            foreach($bundle_data as $row)
                            { 
                                $update_f_value=""; 
                                if(str_replace("'","",$row[csf('update_flag')])==1)
                                {
                                    $update_f_value=explode("**",$row[csf('update_value')]);
                                }
                            ?>
                                <tr id="trBundleListSave_<? echo $i;  ?>">
                                    <td align="center" id="">
                                        <input type="text" id="sirialNo_<? echo $i; ?>" name="sirialNo[]" style="width:25px;" class="text_boxes" value="<? echo $i; ?>" disabled/>
                                        <input type="hidden" id="hiddenExtraTr_<? echo $i;  ?>" name="hiddenExtraTr[]"  value="<? echo $i;  ?>" />                   
                                        <input type="hidden" id="hiddenUpdateFlag_<? echo $i;  ?>" name="hiddenUpdateFlag[]"  value="<? echo $row[csf('update_flag')];?> " />
                                        <input type="hidden" id="hiddenUpdateValue_<? echo $i;  ?>" name="hiddenUpdateValue[]"  value="<? echo $row[csf('update_value')];?> " />
                                    </td>
                                    <td align="center">	
                                        <?
                                            echo create_drop_down( "cboCountryTypeB_".$i, 80, $country_type,'', 0, '',$row[csf('country_type')],'',1); 
                                        ?>
                                         <input type="hidden" id="hiddenCountryTypeB_<? echo $i;  ?>" name="hiddenCountryTypeB[]"  value="<? echo $row[csf('country_type')];?> "/> 
                                    </td> 
                                    <td align="center">	
                                        <?
                                            echo create_drop_down("cboCountryB_".$i,80,$po_country_array,'',0,'',$row[csf('country_id')],'',1,'','','','','','','cboCountryB[]'); 
                                        ?> 
                                        <input type="hidden" id="hiddenCountryB_<? echo $i; ?>" name="hiddenCountryB[]" value="<? echo $row[csf('country_id')];?> " />
                                    </td>
                                    <td align="center" id="update_sizename_<? echo $i;  ?>">
                                        <select name="sizeName[]" id="sizeName_<? echo $i;  ?>" class="text_boxes" style="width:60px; text-align:center; <? if($update_f_value[1]!="") echo "background-color:#F3F;"; ?> "  disabled>
                                        <?
                                        // $l=1;
                                        foreach($sql_size_name as $asf)
                                        {
                                            if($asf[csf("size_id")]==$row[csf('size_id')]) $select_text="selected"; else $select_text="";
                                            ?>	
                                                <option value="<? echo $asf[csf("size_id")]; ?>" <? echo $select_text;  ?>><? echo $size_arr[$asf[csf("size_id")]]; ?> </option>
                                            <?
                                        }
                                        ?>          
                                        </select>
                                    	<input type="hidden" name="hiddenSizeId[]" id="hiddenSizeId_<? echo $i;  ?>" value="<? echo $row[csf('size_id')];  ?>" />
                                    </td>
                                    <td align="center">
                                    	<input type="text" name="rollNo[]" id="rollNo_<? echo $i; ?>" value="<? echo $row[csf('roll_no')]; ?>" class="text_boxes" style="width:50px;  text-align:center" disabled/>
                                    	<input type="hidden" name="rollId[]" id="rollId_<? echo $i; ?>" value="<? echo $row[csf('roll_id')]; ?>"/>
                                    </td>
                                    <td align="center">
                                    	<input type="text" name="bundleNo[]" id="bundleNo_<? echo $i;  ?>" value="<? echo $row[csf('bundle_no')];  ?>" class="text_boxes"  style="width:70px;  text-align:center" disabled/>
                                    </td>
                                    <td align="center">
                                    	<input type="text" name="bundleSizeQty[]" id="bundleSizeQty_<? echo $i;  ?>" onKeyUp="bundle_calclution()" value="<? echo $row[csf('size_qty')];  ?>"  style="width:50px; text-align:right; <? if($update_f_value[0]!="") echo "background-color:#F3F;"; ?>"  class="text_boxes"  disabled/>
                                    	<input type="hidden" name="hiddenSizeQty[]" id="hiddenSizeQty_<? echo $i;  ?>" value="<? echo $row[csf('size_qty')];  ?>"  style="width:50px; text-align:right" class="text_boxes"  disabled/>
                                    </td>
                                    <td align="center">
                                    	<input type="text" name="rmgNoStart[]" id="rmgNoStart_<? echo $i;  ?>" value="<? echo $row[csf('number_start')];  ?>" style="width:50px; text-align:right" class="text_boxes"  disabled />
                                    </td>
                                    <td align="center">
                                    	<input type="text" name="rmgNoEnd[]" id="rmgNoEnd_<? echo $i;  ?>" value="<? echo $row[csf('number_end')];  ?>" style="width:50px; text-align:right" class="text_boxes"  disabled/>
                                    </td>
                                    <td align="center">
                                        <input type="button" value="+" name="addButton[]" id="addButton_<? echo $i;  ?>" style="width:30px" class="formbuttonplasminus" onClick="fnc_addRow('<? echo $i;  ?>','<? echo $i;  ?>')"/>
                                        <input type="button" value="Adj." name="rowUpdate[]" id="rowUpdate_<? echo $i;  ?>" style="width:50px" class="formbuttonplasminus" onClick="fnc_updateRow('<? echo $i;  ?>')"/>
                                    </td>
                                    <td align="center">
                                        <input id="chk_bundle_<? echo $i;  ?>" type="checkbox" name="chk_bundle" >
                                        <input type="hidden" id="hiddenid_<? echo $i; ?>" name="hiddenid_<? echo $i; ?>" value="<? echo $row[csf('id')];  ?>" style="width:15px;" class="text_boxes"/>
                                    </td>
                                </tr>
                            <?
                            	$i++;
                            }
                            ?>
                            </tbody>
                        </table>
                        <table cellpadding="0" cellspacing="0" width="700" border="1" rules="all">
                            <tr>
                                <td colspan="10" align="center" class="button_container">
                                    <? echo load_submit_buttons( $permission, "fnc_cut_lay_bundle_info", 1,0,"clear_size_form()",1);?>
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                <?
                }
                ?>
            </div>  
        </form>
	</div>    
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="rollSize_popup")
{
	echo load_html_head_contents("Roll Size Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
	$sizeDataArray=array();
	$size_datas=explode("|",$size_data);
	foreach($size_datas as $data)
	{
		$datas=explode("_",$data);
		$sizeDataArray[$datas[0]]=$datas[1];
	}
?> 
	<script>
		
		function fnc_close()
		{
			parent.emailwindow.hide();
		}
		
    </script>

</head>

<body>
<div align="center" style="width:650px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:640px; margin-left:2px">
            <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="620">
                <thead>
                    <th width="60">Roll No</th>
                    <th width="70">Roll Wgt.</th>
                    <th width="60">Plies</th>
                    <?
					foreach($sizeDataArray as $key=>$value)
					{
						echo '<th>'.$size_arr[$key].'</th>';
					} 
					?>
                </thead>
               <? 
                   	$rollDatas=explode("**",$rollData); $allData='';
					foreach($rollDatas as $data)
					{
						$datas=explode("=",$data);
						if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						$allData.=$data;
						?>
                        <tr bgcolor="<? echo $bgcolor; ?>"> 
                            <td>
                            	<input type="text" id="rollNo_<? echo $i; ?>" name="rollNo[]" style="width:50px" class="text_boxes_numeric" value="<? echo $datas[1]; ?>">
                            	<input type="hidden" id="rollId_<? echo $i; ?>" name="rollId[]" value="<? echo $datas[2]; ?>">
                            </td>
                            <td><input type="text" id="rollWgt_<? echo $i; ?>" name="rollWgt[]" style="width:60px" class="text_boxes_numeric" value="<? echo $datas[3]; ?>"></td>
                            <td><input type="text" id="piles_<? echo $i; ?>" name="piles[]" style="width:50px" class="text_boxes_numeric" value="<? echo $datas[4]; ?>"></td>
                            <?
							foreach($sizeDataArray as $key=>$value)
							{
								$allData.="=".$value*$datas[4];
							?>
								<td align="center"><input type="text" id="sqty_<? echo $key."_".$i; ?>" name="sqty[]" style="width:50px" class="text_boxes_numeric" value="<? echo $value*$datas[4]; ?>"></td>
                            <?
							} 
							$allData.="|";
							?>
                        </tr>
						<? 
						$i++;
                    } 
                    ?>
            </table>
            <table width="620">
                <tr>
                    <td align="center" >
                        <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
                        <input type="hidden" name="hidden_roll_data" id="hidden_roll_data" value="<? echo chop($allData,'|'); ?>"/>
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

if ($action=="save_update_delete_bundle")
{  
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	if ($operation==1)  // Insert Here=======================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		$cutting_qc_no= return_field_value("cutting_qc_no"," pro_gmts_cutting_qc_mst","cutting_no='".$hidden_cutting_no."'");
		//echo $cutting_qc_no;die;
		if($cutting_qc_no!="") { echo "200**".$cutting_qc_no; die;}
		$id=return_next_id("id","ppl_cut_lay_bundle",1);
		$rID=execute_query("delete from ppl_cut_lay_bundle where mst_id=".$bundle_mst_id." and dtls_id=".$bundle_dtls_id."",0);

		$field_array="id,mst_id,dtls_id,size_id,bundle_num_prefix,bundle_num_prefix_no,bundle_no,number_start,number_end,size_qty,update_flag,update_value,country_type,country_id,roll_id,roll_no,inserted_by,insert_date,status_active,is_deleted";
		for($j=1;$j<=$tot_row;$j++)
			{ 	
				$new_bundle_no="txtBundleNo_".$j;
				$new_bundle_qty="txtBundleQty_".$j;
				$hidden_bundle_qty="hiddenSizeqty_".$j;
				$new_bundle_from="txtBundleFrom_".$j;
				$new_bundle_to="txtBundleTo_".$j;
				$new_bundle_size_id="txtSizeId_".$j;
				$new_update_flag="hiddenUpdateFlag_".$j;
				$hidden_size_id="txtHiddenSizeId_".$j;
				$new_update_value="hiddenUpdateValue_".$j;
				$hiddenCountry="cboCountry_".$j;
				$hiddenCountryType="hiddenCountryType_".$j;
				$rollId="rollId_".$j;
				$rollNo="rollNo_".$j;
				$bundle_prif=explode("-",$$new_bundle_no);
				$new_bundle_prif_no=explode('/',$bundle_prif[2]);
				$new_bundle_prifix=$bundle_prif[0]."-".$bundle_prif[1];
				$update_flag=0;
				$update_flag_value="";
				//echo $$new_update_flag."**".$$new_update_value;die;
				if(str_replace("'","",$$new_update_flag)!=1)
					{
					if(str_replace("'","",$$new_update_flag)==6)
						{
						  if(trim($$hidden_bundle_qty)!=trim($$new_bundle_qty))	
							{
							   $update_flag_value="".str_replace("'","",$$hidden_bundle_qty)."";
							   $update_flag=1;
							}
						else
							{
								$update_flag_value="";
							}
						if(trim($$hidden_size_id)!=trim($$new_bundle_size_id))	
							{
							   $update_flag_value.="**".str_replace("'","",$$new_bundle_size_id)."";
							   $update_flag=1;
							}
						else
							{
								$update_flag_value.="**";
							}
						}
					}
				else
					{
						$update_flag=1;
						$update_flag_value=$$new_update_value;
					}
					//echo $update_flag_value."***";die;
				if($data_array!="") $data_array.=",";
				 $data_array.="(".$id.",".$bundle_mst_id.",".$bundle_dtls_id.",".$$new_bundle_size_id.",'".$new_bundle_prifix."','".$new_bundle_prif_no[0]."','".$$new_bundle_no."',".$$new_bundle_from.",".$$new_bundle_to.",".$$new_bundle_qty.",".$update_flag.",'".$update_flag_value."','".str_replace("'","",$$hiddenCountryType)."','".str_replace("'","",$$hiddenCountry)."','".str_replace("'","",$$rollId)."','".str_replace("'","",$$rollNo)."','".$user_id."','".$pc_date_time."',1,0)";
				$id = $id+1;
			}
		//echo $data_array;die;	
		//echo "10**insert into ppl_cut_lay_bundle($field_array) values".$data_array;die;
		$rID1=sql_insert("ppl_cut_lay_bundle",$field_array,$data_array,1);
		//echo "10**".$rID.$rID1;die;
		if($db_type==0)
		{
			if($rID && $rID1)
			{
				mysql_query("COMMIT");  
				echo "0**".$bundle_mst_id."**".$bundle_dtls_id;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".$bundle_mst_id."**".$bundle_dtls_id;
			}
		}
		else if($db_type==2 || $db_type==1 )
			{
			    if($rID && $rID1)
					{
						oci_commit($con);   
						echo "0**".$bundle_mst_id."**".$bundle_dtls_id;
					}
				else{
						oci_rollback($con);
						echo "10**".$bundle_mst_id."**".$bundle_dtls_id;
					}
			}
			
		disconnect($con);
		die;
	}
	else if ($operation==2)   // Delete Here=======================================================================
	{
		
	}		
}
//----------------------------------bundle qty update finish---------------------------------------------------------------------------------


if($action=="report_bundle_printer")
{
	$data=explode("***",$data);
	$con = connect();
	if($db_type==0)	{ mysql_query("BEGIN"); }
	$buyer_library=return_library_array( "select id,short_name from lib_buyer  ", "id", "short_name");
	$color_library=return_library_array( "select id, color_name from lib_color", "id", "color_name");
	$table_no_library=return_library_array( "select id,table_no  from  lib_cutting_table", "id", "table_no"  );
	$color_sizeID_arr=sql_select( "select id,size_id,bundle_no,number_start,number_end,size_qty from ppl_cut_lay_bundle
	                              where mst_id=$data[1] and dtls_id=$data[2] order by id" );  //where id in ($data)
	$color_sizeID_arr=sql_select( "select id,size_id,bundle_no,number_start,number_end,size_qty from ppl_cut_lay_bundle where id in ( $data[0] ) " );  //where id in ($data)
	
	$sql_name=sql_select("select b.buyer_name,b.style_ref_no,b.product_dept,a.po_number from wo_po_details_master b,wo_po_break_down a 
	                      where a.job_no_mst=b.job_no and a.id=$data[5]");
    foreach($sql_name as $value)
	 {
		 $product_dept_name=$value[csf('product_dept')];
		 $style_name=$value[csf('style_ref_no')];
		 $buyer_name=$value[csf('buyer_name')];
		 $po_number=$value[csf('po_number')];
	 }
	 $sql_cut_name=sql_select("select entry_date,table_no,cut_num_prefix_no,batch_id,company_id from ppl_cut_lay_mst where id=$data[1]");
	 foreach($sql_cut_name as $cut_value)
	 {
		 $table_name=$table_no_library[$cut_value[csf('table_no')]];
	     $cut_date=$cut_value[csf('entry_date')];
         $cut_prifix=$cut_value[csf('cut_num_prefix_no')];
		 $company_id=$cut_value[csf('company_id')];
		 $batch_no=$cut_value[csf('batch_id')];
		 $comp_name=return_field_value("company_short_name","lib_company", "id=$company_id");
		 $new_cut_no=$comp_name."-".$cut_prifix;
		 $bundle_title="";
	 }
	 $bundle_calculate_id=return_next_id("id", "ppl_cut_lay_bundle_history",1);
	 $field_array_bundle="I1,I2,I3,I4,I5,I6,I7,I8,I9,I10";
	 $field_array="id,order_id,mst_id,detls_id,total_bundle,inserted_by,insert_date";
	 $data_array_print="";
	 $i=1;
	 foreach($color_sizeID_arr as $val)
	      {
			 $field1=$val[csf("bundle_no")];
			 $field2=$new_cut_no.",".$cut_date;
			 $field3=$buyer_library[$buyer_name].",".$po_number;
			 $field4=$style_name;
			 $field5=$garments_item[$data[3]];
			 $field6=$color_library[$data[4]];
			 $field7=$size_arr[$val[csf("size_id")]].",".$val[csf("bundle_no")];
			 $field8=$val[csf("size_qty")].",".$val[csf("number_start")]."-".$val[csf("number_end")];
			 $field9=$batch_no;
			 if(trim($data_array_print)!="") $data_array_print.=",";
			 $data_array_print.="('".$field1."','".$field2."','".$field3."','".$field4."','".$field5."','".$field6."','".$field7."','".$field8."','".$field9."','".$table_name."')";
			 $i++;
		 }
		 $total_bundle=$i-1;
		 $data_array="(".$bundle_calculate_id.",'".$data[5]."','".$data[1]."','".$data[2]."','".$total_bundle."','".$user_id."','".$pc_date_time."')";
		// echo $data_array;die;
		 $rID=sql_insert("ppl_cut_lay_bundle_history",$field_array,$data_array,1); 
		 $rID1=sql_insert("LABEL_OUT",$field_array_bundle,$data_array_print,1); 
		 if($db_type==0)
			 {
				if($rID && $rID1)
				   {
					mysql_query("COMMIT");  
					echo 0;
					}
				else
				   {
					mysql_query("ROLLBACK"); 
					echo 10;
				   }
			 }
			if($db_type==2 || $db_type==1 )
			  {
				if($rID && $rID1)
				   {
					oci_commit($con); 
					echo 0;
					}
				else
				   {
					oci_rollback($con);
					echo 10;
				   }
			  }
			disconnect($con);
			die;
	 
}
//bundle_bar_code stiker****************************************************************************************************************************************************

if($action=="report_bundle_text_file")
{
	$data=explode("***",$data);
	$buyer_library=return_library_array( "select id,short_name from lib_buyer  ", "id", "short_name");
	$color_library=return_library_array( "select id, color_name from lib_color", "id", "color_name");
	$table_no_library=return_library_array( "select id,table_no  from  lib_cutting_table", "id", "table_no"  );
	$color_sizeID_arr=sql_select( "select id,size_id,bundle_no,number_start,number_end,size_qty from ppl_cut_lay_bundle where id in ( $data[0] ) " );  //where id in ($data)
    $bundle_array=array();
	 $sql_name=sql_select("select b.buyer_name,b.style_ref_no,b.product_dept,a.po_number from wo_po_details_master b,wo_po_break_down a where a.job_no_mst=b.job_no and a.id=$data[6]");
	 foreach($sql_name as $value)
	 {
		 $product_dept_name=$value[csf('product_dept')];
		 $style_name=$value[csf('style_ref_no')];
		 $buyer_name=$value[csf('buyer_name')];
		 $po_number=$value[csf('po_number')];
	 }
	 $sql_cut_name=sql_select("select entry_date,table_no,cut_num_prefix_no,batch_id,company_id from ppl_cut_lay_mst where id=$data[2]");
	 foreach($sql_cut_name as $cut_value)
	 {
		 $table_name=$cut_value[csf('table_no')];
	     $cut_date=change_date_format($cut_value[csf('entry_date')]);
         $cut_prifix=$cut_value[csf('cut_num_prefix_no')];
		 $company_id=$cut_value[csf('company_id')];
		 $batch_no=$cut_value[csf('batch_id')];
		 $comp_name=return_field_value("company_short_name","lib_company", "id=$company_id");
		 $new_cut_no=$comp_name."-".$cut_prifix;
		 $bundle_title="";

	 }
			foreach (glob(""."*.zip") as $filename)
			{			
			@unlink($filename);
		    }
		    $i=1;
			$zip = new ZipArchive();			// Load zip library	
			$filename = str_replace(".sql",".zip",'norsel_bundle.sql');			// Zip name
			if($zip->open($filename, ZIPARCHIVE::CREATE)!==TRUE)
			{		// Opening zip file to load files
				$error .=  "* Sorry ZIP creation failed at this time<br/>"; echo $error;
			}
			 $batch_number="";
			 if ($batch_no!="") $batch_number="(".$batch_no.")";
			foreach($color_sizeID_arr as $val)
			   {
						$file_name="NORSEL-IMPORT_".$i;
						$myfile = fopen($file_name.".txt", "w") or die("Unable to open file!");
						$txt ="Norsel_imp\r\n1\r\n";
						$txt .=$val[csf("bundle_no")]."\r\n";
						$txt .="Bundle: ".$val[csf("bundle_no")]."".$batch_number."\r\n";
						$txt .= "Cut No ".$new_cut_no.", ".$cut_date."\r\n";
						$txt .= $buyer_library[$buyer_name].", Ord: ". $po_number."\r\n";
						$txt .="Style ". $style_name."\r\n";
						$txt .=$garments_item[$data[4]]."\r\n";
						$txt .="Color ".trim($color_library[$data[5]])."\r\n";
						$txt .="Size ". $size_arr[$val[csf("size_id")]].", Table ".$table_no_library[$table_name]."\r\n";
						$txt .= "Gmts Qty. ".$val[csf("size_qty")];
						$txt .= ", SL No ".$val[csf("number_start")]."-".$val[csf("number_end")];
						
					
						fwrite($myfile, $txt);
						fclose($myfile);
					$i++;
				 }
				 foreach (glob(""."*.txt") as $filenames){			
				   $zip->addFile($file_folder.$filenames);			// Adding files into zip
				}
			$zip->close();
	     
	foreach (glob(""."*.txt") as $filename) {			
			@unlink($filename);
		}
	echo "norsel_bundle";
	exit();
}

if($action=="print_report_bundle_barcode_eight")
{
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	//define('FPDF_FONTPATH', '../../../ext_resource/pdf/fpdf/font/');
	//require('../../../ext_resource/pdf/code39.php');
	//require('file://///192.168.11.252/logic_erp_3rd_version/production/requires/html_table.php');
	$data_all=$data;
	$data=explode("***",$data);
	?>
      <script>
		
		var selected_id = new Array;
		var selected_name = new Array;
		
    	function check_all_data() {
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 0;
			for( var i = 1; i <= tbl_row_count; i++ ) {
				var onclickString = $('#tr_' + i).attr('onclick');
				var paramArr = onclickString.split("'");
				var functionParam = paramArr[1];
				js_set_value( functionParam );
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) { 
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( strCon ) 
		{
				var splitSTR = strCon.split("_");
				var str = splitSTR[0];
				var selectID = splitSTR[1];
				var selectDESC = splitSTR[2];
				//$('#txt_individual_id' + str).val(splitSTR[1]);
				//$('#txt_individual' + str).val('"'+splitSTR[2]+'"');
				
				toggle( document.getElementById( 'tr_' + str ), '#FFFFCC' );
				
				if( jQuery.inArray( selectID, selected_id ) == -1 ) {
					selected_id.push( selectID );
					selected_name.push( selectDESC );					
				}
				else {
					for( var i = 0; i < selected_id.length; i++ ) {
						if( selected_id[i] == selectID ) break;
					}
					selected_id.splice( i, 1 );
					selected_name.splice( i, 1 ); 
				}
				var id = ''; var name = ''; var job = '';
				for( var i = 0; i < selected_id.length; i++ ) {
					id += selected_id[i] + ',';
					name += selected_name[i] + ','; 
				}
				id 		= id.substr( 0, id.length - 1 );
				name 	= name.substr( 0, name.length - 1 ); 
				
				$('#txt_selected_id').val( id );
				$('#txt_selected').val( name ); 
		
	} 
	</script>
    <?
	 $sql_cut_name=sql_select("select entry_date,table_no,cut_num_prefix_no,batch_id,company_id from ppl_cut_lay_mst where id=$data[2]");
	 foreach($sql_cut_name as $cut_value)
	 {
		 $table_name=$cut_value[csf('table_no')];
	     $cut_date=change_date_format($cut_value[csf('entry_date')]);
         $cut_prifix=$cut_value[csf('cut_num_prefix_no')];
		 $company_id=$cut_value[csf('company_id')];
		 $batch_no=$cut_value[csf('batch_id')];
		 $comp_name=return_field_value("company_short_name","lib_company", "id=$company_id");
		 $new_cut_no=$comp_name."-".$cut_prifix;
		 $bundle_title="";

	 }
    $sql_bundle_copy="select id,bundle_use_for from ppl_bundle_title where company_id=$company_id";
	echo  create_list_view("tbl_list_search", "Bundle Use For", "240","240","250",0, $sql_bundle_copy, "js_set_value", "id,bundle_use_for", "", 1, "0", $arr, "bundle_use_for", "","setFilterGrid('tbl_list_search',-1)",'0',"",1);
    echo "<input type='hidden' id='txt_selected_id' />";
	echo "<input type='hidden' id='txt_selected' />";
exit();	
	
}
	
if($action=="print_barcode_eitht")
{	
	
	define('FPDF_FONTPATH', '../../../ext_resource/pdf/fpdf/font/');
	require('../../../ext_resource/pdf/code39.php');
	//require('file://///192.168.11.252/logic_erp_3rd_version/production/requires/html_table.php');
	
	$data=explode("***",$data);
	$detls_id=$data[3];
	$buyer_library=return_library_array( "select id,short_name from lib_buyer  ", "id", "short_name");
	$color_library=return_library_array( "select id, color_name from lib_color", "id", "color_name");
	$table_no_library=return_library_array( "select id,table_no  from  lib_cutting_table", "id", "table_no"  );
	$country_arr=return_library_array( "select id, country_name from lib_country",'id','country_name'); 
	// $sub_process_id=return_field_value2("group_concat(b.sub_process_id)  as sub_process_id ","pro_recipe_entry_dtls b, pro_recipe_entry_mst a",
	$order_cut_no=return_field_value(" order_cut_no "," ppl_cut_lay_dtls"," id=$detls_id and status_active=1 and is_deleted=0 ","order_cut_no");
	//echo $order_cut_no;
	$pdf=new PDF_Code39();
	//$pdf->SetFont('Times', '', 20);
	$pdf->AddPage();
	
	$color_sizeID_arr=sql_select("select a.id,a.size_id,a.bundle_no,a.number_start,a.number_end,a.size_qty,a.country_id,a.roll_no,b.bundle_sequence 
	from ppl_cut_lay_bundle  a,ppl_cut_lay_size_dtls b
	where a.mst_id=b.mst_id and a.dtls_id=b.dtls_id and a.size_id=b.size_id and a.id in ($data[0]) order by b.bundle_sequence,a.id");
	$i=10; $j=12; $k=0;
    $bundle_array=array();
	$br=0;
	$n=0;
	 $sql_name=sql_select("select b.buyer_name,b.style_ref_no,b.product_dept,a.po_number from wo_po_details_master b,wo_po_break_down a where a.job_no_mst=b.job_no and a.id=$data[6]");
	 foreach($sql_name as $value)
	 {
		 $product_dept_name=$value[csf('product_dept')];
		 $style_name=$value[csf('style_ref_no')];
		 $buyer_name=$value[csf('buyer_name')];
		 $po_number=$value[csf('po_number')];
	 }
	 
	 $sql_cut_name=sql_select("select entry_date,table_no,cut_num_prefix_no,batch_id,company_id from ppl_cut_lay_mst where id=$data[2]");
	 foreach($sql_cut_name as $cut_value)
	 {
		 $table_name=$cut_value[csf('table_no')];
	     $cut_date=change_date_format($cut_value[csf('entry_date')]);
         $cut_prifix=$cut_value[csf('cut_num_prefix_no')];
		 $company_id=$cut_value[csf('company_id')];
		 $batch_no=$cut_value[csf('batch_id')];
		 $comp_name=return_field_value("company_short_name","lib_company", "id=$company_id");
		 $new_cut_no=$comp_name."-".$cut_prifix;
		 $bundle_title="";
	 }
    	 $sql_bundle_copy=sql_select("select id,bundle_use_for from ppl_bundle_title where company_id=$company_id and id in ($data[7])");
		 $cope_page=1;
		 if(count($sql_bundle_copy)!=0)
		 {
			 foreach($color_sizeID_arr as $val)
			 {
				if($br==8) { $pdf->AddPage(); $br=0; $i=10; $j=12; $k=0; }
				foreach($sql_bundle_copy as $inf)
				   {
						if($br==8) 
						{
							 $pdf->AddPage(); $br=0; $i=10; $j=12; $k=0;
						}
						
						if( $k>0 && $k<2 ) { $i=$i+105; }
							$pdf->Code39($i, $j, $val[csf("bundle_no")]);
							$pdf->Code39($i+45, $j-4, "Bundle Card", $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;
							$pdf->Code39($i+45, $j+1,  $inf[csf("bundle_use_for")], $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;
							$pdf->Code39($i+45, $j+6, "Roll No: ". $val[csf("roll_no")], $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;						
							$pdf->Code39($i, $j+6, "Cut Sys No: ".$new_cut_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i+38, $j+6, "Cut Date	 : ".$cut_date, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i, $j+11,  "Buyer : ".$buyer_library[$buyer_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i+38, $j+11,"Ord:".$po_number, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i, $j+16,  "Style Ref  :  ".$style_name, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i+38, $j+21, "Item :  ".$garments_item[$data[4]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							//$pdf->Code39($i+40, $j+21, "Table No :  ".$table_no_library[$table_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i, $j+21, "Size :  ".$size_arr[$val[csf("size_id")]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i, $j+26, "Table No :  ".$table_no_library[$table_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i+38, $j+26, "Color	:  ".$color_library[$data[5]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						   $pdf->Code39($i+38, $j+31, "Bundle No:".$val[csf("bundle_no")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
	
							$pdf->Code39($i, $j+31, "Batch No: ".$batch_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
			
							//$pdf->Code39($i+38, $j+36, "Dept : ".$product_dept[$product_dept_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i+38, $j+36, "Gmts. No :  ".$val[csf("number_start")]."-".$val[csf("number_end")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i, $j+36, "Gmts. Qnty : ".$val[csf("size_qty")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i, $j+42, "Order Cut No: ".$order_cut_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
							$pdf->Code39($i+38, $j+42, "Country: ".$country_arr[$val[csf("country_id")]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$k++;
						
						if($k==2)
						{  $k=0; $i=10; $j=$j+75; }
						$br++;
						$cope_page++;
					 }
					// $br=8;
			   
			   }   
	    }
		else
		{
		   foreach($color_sizeID_arr as $val)
			   {
					if($br==8) { $pdf->AddPage(); $br=0; $i=10; $j=12; $k=0; }
					if( $k>0 && $k<2 ) { $i=$i+105; }
						$pdf->Code39($i, $j, $val[csf("bundle_no")]);
						$pdf->Code39($i+45, $j-4, "Roll No: ". $val[csf("roll_no")], $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;
						$pdf->Code39($i+45, $j+1,  $inf[csf("bundle_use_for")], $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;						
						$pdf->Code39($i, $j+6, "Cutting No: ".$new_cut_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+6, "Cut Date	 : ".$cut_date, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+11,  "Buyer : ".$buyer_library[$buyer_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+11,"Ord:".$po_number, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+16,  "Style Ref  :  ".$style_name, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+21, "Item :  ".$garments_item[$data[4]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						//$pdf->Code39($i+40, $j+21, "Table No :  ".$table_no_library[$table_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+21, "Size :  ".$size_arr[$val[csf("size_id")]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+26, "Table No :  ".$table_no_library[$table_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+26, "Color	:  ".$color_library[$data[5]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
					   $pdf->Code39($i+38, $j+31, "Bundle No:".$val[csf("bundle_no")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;

						$pdf->Code39($i, $j+31, "Batch No: ".$batch_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
		
						//$pdf->Code39($i+38, $j+36, "Dept : ".$product_dept[$product_dept_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+36, "Gmts. No :  ".$val[csf("number_start")]."-".$val[csf("number_end")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+36, "Gmts. Qnty : ".$val[csf("size_qty")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						
					$k++;
					
					if($k==2)
					{  $k=0; $i=10; $j=$j+75; }
					$br++;
				
				} 
		}
	foreach (glob(""."*.pdf") as $filename) {			
			@unlink($filename);
		}
	$name = 'bundle_barcode_' . date('j-M-Y_h-iA') . '.pdf';
	$pdf->Output( "".$name, 'F');
	echo $name;
	exit();
}

if($action=="print_report_bundle_barcode")
{
	define('FPDF_FONTPATH', '../../../ext_resource/pdf/fpdf/font/');
	require('../../../ext_resource/pdf/code39.php');
	//require('file://///192.168.11.252/logic_erp_3rd_version/production/requires/html_table.php');
	$data=explode("***",$data);
	
	//$ext_data=explode("__",$data[1]);
	//$cs_data=explode("__",$data[2]);
	$buyer_library=return_library_array( "select id,short_name from lib_buyer  ", "id", "short_name");
	$color_library=return_library_array( "select id, color_name from lib_color", "id", "color_name");
	$table_no_library=return_library_array( "select id,table_no  from  lib_cutting_table", "id", "table_no"  );
	$country_arr=return_library_array( "select id, country_name from lib_country",'id','country_name');
	$pdf=new PDF_Code39();
	//$pdf->SetFont('Times', '', 20);
	$pdf->AddPage();
	$color_sizeID_arr=sql_select( "select id,size_id,bundle_no,number_start,number_end,size_qty,country_id from ppl_cut_lay_bundle where id in ( $data[0] ) " );  //where id in ($data)
	$i=5; $j=10; $k=0;
    $bundle_array=array();
	$br=0;
	$n=0;
	 $sql_name=sql_select("select b.buyer_name,b.style_ref_no,b.product_dept,a.po_number from wo_po_details_master b,wo_po_break_down a where a.job_no_mst=b.job_no and a.id=$data[6]");
	 foreach($sql_name as $value)
	 {
		 $product_dept_name=$value[csf('product_dept')];
		 $style_name=$value[csf('style_ref_no')];
		 $buyer_name=$value[csf('buyer_name')];
		 $po_number=$value[csf('po_number')];
		 
		 
	 }
	 
	 $sql_cut_name=sql_select("select entry_date,table_no,cut_num_prefix_no,batch_id,company_id from ppl_cut_lay_mst where id=$data[2]");
	 foreach($sql_cut_name as $cut_value)
	 {
		 $table_name=$cut_value[csf('table_no')];
	     $cut_date=change_date_format($cut_value[csf('entry_date')]);
         $cut_prifix=$cut_value[csf('cut_num_prefix_no')];
		 $company_id=$cut_value[csf('company_id')];
		 $batch_no=$cut_value[csf('batch_id')];
		 $comp_name=return_field_value("company_short_name","lib_company", "id=$company_id");
		 $new_cut_no=$comp_name."-".$cut_prifix;
		 $bundle_title="";

	 }
    	 $sql_bundle_copy=sql_select("select id,bundle_use_for from ppl_bundle_title where company_id=$company_id");
		 
		 $cope_page=1;
		 if(count($sql_bundle_copy)!=0)
		 {
		 foreach($sql_bundle_copy as $inf)
		 {
			if($br==6) { $pdf->AddPage(); $br=0; $i=5; $j=10; $k=0; }
			foreach($color_sizeID_arr as $val)
			   {
				    
					if($br==6) 
					{
						 $pdf->AddPage(); $br=0; $i=5; $j=10; $k=0;
					     
					 }
					
					if( $k>0 && $k<2 ) { $i=$i+100; }
					    
						$pdf->Code39($i, $j, $val[csf("bundle_no")]);
						$pdf->Code39($i+45, $j-4, "Bundle Card ", $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;
						$pdf->Code39($i+45, $j, "Country: ".$country_arr[$val[csf("country_id")]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+45, $j+1,  $inf[csf("bundle_use_for")], $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;
						$pdf->Code39($i, $j+6, "Cutting No: ".$new_cut_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+6, "Cut Date	 : ".$cut_date, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+12,  "Buyer : ".$buyer_library[$buyer_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+12,"Ord:".$po_number, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+18,  "Style Ref  :  ".$style_name, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+24, "Item :  ".$garments_item[$data[4]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+30, "Table No :  ".$table_no_library[$table_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+36, "Color	:  ".$color_library[$data[5]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+30, "Size :  ".$size_arr[$val[csf("size_id")]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+42, "Dept : ".$product_dept[$product_dept_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						
					   $pdf->Code39($i, $j+42, "Bundle No:".$val[csf("bundle_no")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+48, "Gmts. No :  ".$val[csf("number_start")]."-".$val[csf("number_end")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+48, "Gmts. Qnty : ".$val[csf("size_qty")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+54, "Batch No: ".$batch_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
					$k++;
					
					if($k==2)
					{  $k=0; $i=5; $j=$j+90; }
					$br++;
				 }
				 $br=6;
		    $cope_page++;
	    }  
		 }
		else
		{
		   foreach($color_sizeID_arr as $val)
			   {
					if($br==6) { $pdf->AddPage(); $br=0; $i=5; $j=10; $k=0; }
					if( $k>0 && $k<2 ) { $i=$i+100; }
						$pdf->Code39($i, $j, $val[csf("bundle_no")]);
						//$pdf->Code39($i+45, $j, "Bundle Card ".$bundle_title, $ext = true, $cks = false, $w = 0.4, $h = 3, $wide = true, true) ;
						$pdf->Code39($i, $j+6, "Cutting No: ".$new_cut_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+6, "Cut Date	 : ".$cut_date, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+12,  "Buyer : ".$buyer_library[$buyer_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+12,"Ord:".$po_number, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+18,  "Style Ref  :  ".$style_name, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+24, "Item :  ".$garments_item[$data[4]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+30, "Table No :  ".$table_no_library[$table_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+36, "Color	:  ".$color_library[$data[5]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+30, "Size :  ".$size_arr[$val[csf("size_id")]], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+42, $j+42, "Dept : ".$product_dept[$product_dept_name], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						
					   $pdf->Code39($i, $j+42, "Bundle No:".$val[csf("bundle_no")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+48, "Gmts. No :  ".$val[csf("number_start")]."-".$val[csf("number_end")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i+38, $j+48, "Gmts. Qnty : ".$val[csf("size_qty")], $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
						$pdf->Code39($i, $j+54, "Batch No: ".$batch_no, $ext = true, $cks = false, $w = 0.2, $h = 10, $wide = true, true) ;
					$k++;
					
					if($k==2)
					{  $k=0; $i=5; $j=$j+90; }
					$br++;
				
				} 
		}
	foreach (glob(""."*.pdf") as $filename) {			
			@unlink($filename);
		}
	$name = 'bundle_barcode_' . date('j-M-Y_h-iA') . '.pdf';
	$pdf->Output( "".$name, 'F');
	echo $name;
	exit();
}
//save size and bundle
if($action=="save_update_delete_size")
{	 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 

	if( $operation==0 ) // Insert Here----------------------------------------------------------
	{
    	$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
		$cutting_qc_no= return_field_value("cutting_qc_no","pro_gmts_cutting_qc_mst","cutting_no='".$cut_no."'");
		
		$cutData=sql_select("select cut_num_prefix_no, job_no from ppl_cut_lay_mst where cutting_no = '".$cut_no."'");
		//$cut_on_prifix = return_field_value("cut_num_prefix_no","ppl_cut_lay_mst","cutting_no = '".$cut_no."'");
		//echo "10**".$cut_on_prifix."**".$cutData[0][csf('cut_num_prefix_no')]."**".$cutData[0][csf('job_no')];die;
		$cut_on_prifix=$cutData[0][csf('cut_num_prefix_no')];
		$job_no=$cutData[0][csf('job_no')];
		
		//echo $cut_on_prifix;die;
		if($cutting_qc_no!="") { echo "201**".$mst_id."**".$dtls_id."**".$cutting_qc_no; die;}
		
		$sizeRatioArr=array(); $sizeQtyArr=array(); $sizeQtyArrForC=array();
		$id_size=return_next_id("id", "ppl_cut_lay_size_dtls", 1);	
		$field_array_size="id,mst_id,dtls_id,color_id,size_id,size_ratio,marker_qty,bundle_sequence,inserted_by,insert_date";
		for($i=1; $i<=$size_row_num; $i++)
		{
			$hidden_sizef_id="hidden_sizef_id_".$i;
			$txt_layf_balance="txt_layf_balance_".$i;
			$txt_sizef_ratio="txt_sizef_ratio_".$i;
			$txt_sizef_qty="txt_sizef_qty_".$i;
			$bundle_sequence="txt_bundle_".$i;

			if(str_replace("'",'',$$txt_sizef_qty)>0)
			{
				if(str_replace("'",'',$$bundle_sequence)>0)
				{
					$seq=str_replace("'",'',$$bundle_sequence);
				}
				else
				{
					$max_seq++;
					$seq=$max_seq;
				}
				
				$dataSize=$mst_id.",".$dtls_id.",".$color_id.",".$$hidden_sizef_id.",".$$txt_sizef_ratio.",".$$txt_sizef_qty.",".$seq;
				$data_array_up[$seq]=$dataSize;
				
				$sizeRatioArr[str_replace("'",'',$$hidden_sizef_id)]=str_replace("'",'',$$txt_sizef_ratio);
				$sizeQtyArr[str_replace("'",'',$$hidden_sizef_id)]=str_replace("'",'',$$txt_sizef_qty);
				$sizeQtyArrForC[str_replace("'",'',$$hidden_sizef_id)]=str_replace("'",'',$$txt_sizef_qty);
			}
		}
		
		ksort($data_array_up);
		foreach($data_array_up as $sequence=>$data)
		{
			if($data_array_size!="") $data_array_size.= ",";
			$data_array_size.="(".$id_size.",".$data.",".$user_id.",'".$pc_date_time."')";
			$id_size++; 
		}
		
		$roll_size_arr=array(); $roll_no_arr=array(); $rollsizeBl=array();
		$rollDatas=explode("|",$roll_data);
		$rollDtls_id=return_next_id("id", "ppl_cut_lay_roll_dtls",1);
		$field_array_roll_dtls="id,mst_id,dtls_id,roll_id,roll_no,roll_wgt,plies,size_id,size_qty,inserted_by,insert_date";
		foreach($rollDatas as $data)
		{
			$datas=explode("=",$data);
			$roll_no=$datas[1];
			$roll_id=$datas[2];
			$roll_wgt=$datas[3];
			$plies=$datas[4];
			
			if($roll_id=="" || $roll_id==0) $roll_id=$rollDtls_id;
			
			$roll_no_arr[$roll_id]=$roll_no;
			foreach($sizeRatioArr as $size_id=>$size_ratio)
			{
				$size_qty=$size_ratio*$plies;
				if($data_array_roll_dtls!="") $data_array_roll_dtls.= ",";
				$data_array_roll_dtls.="(".$rollDtls_id.",".$mst_id.",".$dtls_id.",'".$roll_id."','".$roll_no."','".$roll_wgt."','".$plies."','".$size_id."',".$size_qty.",".$user_id.",'".$pc_date_time."')";
				
				$rollsizeBl[$size_id][$roll_id]=$size_qty;
				$rollDtls_id++;
			}
		}

		$bundle_no_array=array();
		$bundle_id=return_next_id("id", "ppl_cut_lay_bundle",1);
		$field_array_bundle="id,mst_id,dtls_id,size_id,bundle_num_prefix,bundle_num_prefix_no,bundle_no,number_start,number_end,size_qty,country_type,country_id,roll_id,roll_no,inserted_by,insert_date";
		/*$sql_bundle=sql_select("SELECT country_type, country_id, max(bundle_num_prefix_no) as num_prefix, max(number_end) as last_rmg FROM ppl_cut_lay_bundle WHERE mst_id='".$mst_id."' group by country_type, country_id");
		foreach($sql_bundle as $row)
		{
			$bundle_no_array[$row[csf('country_type')]][$row[csf('country_id')]]['num_prefix']=$row[csf('num_prefix')];
			$bundle_no_array[$row[csf('country_type')]][$row[csf('country_id')]]['last_rmg']=$row[csf('last_rmg')];
		}*/
		if($size_wise_repeat_cut_no==1)
		{
			$sql_bundle=sql_select("SELECT size_id, max(number_end) as last_rmg FROM ppl_cut_lay_bundle WHERE mst_id='".$mst_id."' group by size_id");
			foreach($sql_bundle as $row)
			{
				$bundle_no_array[$row[csf('size_id')]]=$row[csf('last_rmg')];
			}
		}
		else
		{
			$last_rmg_no=return_field_value("max(a.number_end) as last_rmg", "ppl_cut_lay_bundle a, ppl_cut_lay_mst b","a.mst_id=b.id and b.job_no='".$job_no."'","last_rmg");
		}
		
		$last_bundle_no=return_field_value("max(bundle_num_prefix_no) as last_prefix", "ppl_cut_lay_bundle","mst_id=$mst_id","last_prefix");
		$update_id=''; $bundle_prif_no=$last_bundle_no; $size_country_array=array(); $country_type_array=array();
		
		$id=return_next_id("id", "ppl_cut_lay_size", 1); 
		$field_array="id,mst_id,dtls_id,color_id,size_id,size_ratio,marker_qty,country_type,country_id,size_wise_repeat,inserted_by,insert_date";
		for($i=1; $i<=$row_num; $i++)
		{
			$txt_size_id="hidden_size_id_".$i;
			$txt_lay_balance="txt_lay_balance_".$i;
			$cboCountryType="cboCountryType_".$i;
			$cboCountry="cboCountry_".$i;
			
			$marker_qty=0;
			$size_id=str_replace("'",'',$$txt_size_id);
			$lay_balance=str_replace("'",'',$$txt_lay_balance);
			$size_qty=$sizeQtyArrForC[$size_id];
			$country_type_array[str_replace("'",'',$$cboCountry)]=str_replace("'",'',$$cboCountryType);
			
			if($size_qty>0)
			{
				if($size_qty>$lay_balance) 
				{
					$marker_qty=$lay_balance; 
					$sizeQtyArrForC[$size_id]-=$marker_qty;
				}
				else 
				{
					$marker_qty=$size_qty;
					$sizeQtyArrForC[$size_id]=0;
				}
				$size_country_array[$size_id][str_replace("'",'',$$cboCountry)]+=$marker_qty;
				
				if($data_array!="") $data_array.= ",";
				$data_array.="(".$id.",".$mst_id.",".$dtls_id.",".$color_id.",".$$txt_size_id.",0,".$marker_qty.",".$$cboCountryType.",".$$cboCountry.",".$size_wise_repeat_cut_no.",".$user_id.",'".$pc_date_time."')";
				$id=$id+1;
			}
		}
		
		//echo "10**";print_r($sizeQtyArr);die;
		foreach($sizeQtyArr as $size_id=>$size_qty)
		{
			if($size_wise_repeat_cut_no==1)
			{
				$last_rmg_no=$bundle_no_array[$size_id];
			}
			
			$erange=$last_rmg_no;	
			foreach($size_country_array[$size_id] as $country_id=>$size_country_qty)
			{
				$srange=0; $bl_size_qty=$size_country_qty;
				$bundle_per_size=ceil($size_country_qty/str_replace("'","",$bundle_per_pcs));
				for($k=1; $k<=$bundle_per_size; $k++)
				{
					$roll_no=''; $roll_id='';
					foreach($roll_no_arr as $rollId=>$rollNo)
					{
						if($bl_size_qty>0)
						{
							$blRollQty=$rollsizeBl[$size_id][$rollId];
							//echo $bundle_qty."**".$blRollQty."**".$rollId."**".$k."\n";
							if($bl_size_qty>$bundle_per_pcs) 
							{
								$bundle_qty=$bundle_per_pcs;
							}
							else 
							{
								$bundle_qty=$bl_size_qty;
							}
							
							if($blRollQty>0)
							{
								$roll_id=$rollId; $roll_no=$rollNo;
								if($blRollQty>=$bundle_qty)
								{
									$rollsizeBl[$size_id][$rollId]-=$bundle_qty;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty-1;
									$tot_bundle_qty+=$bundle_qty;
									$bl_size_qty-=$bundle_qty;
									
									$country_type=$country_type_array[$country_id];
									
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty.",'".$country_type."',".$country_id.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$bundle_id=$bundle_id+1;
									break;
								}
								else
								{
									$bundle_qty2=$rollsizeBl[$size_id][$rollId];
									$rollsizeBl[$size_id][$rollId]=0;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty2-1;
									$tot_bundle_qty+=$bundle_qty2;
									$bl_size_qty-=$bundle_qty2;
									
									$country_type=$country_type_array[$country_id];
									
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty2.",'".$country_type."',".$country_id.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$bundle_id=$bundle_id+1;
								}
							}
						}
					}
				}
			}
			
			if($data_array!="") $data_array.= ",";
			$data_array.="(".$id.",".$mst_id.",".$dtls_id.",".$color_id.",".$$txt_size_id.",0,".$marker_qty.",".$$cboCountryType.",".$$cboCountry.",".$size_wise_repeat_cut_no.",".$user_id.",'".$pc_date_time."')";
			$id=$id+1;
		}
		
		/*for($i=1; $i<=$row_num; $i++)
		{
			$txt_size_id="hidden_size_id_".$i;
			$txt_lay_balance="txt_lay_balance_".$i;
			$cboCountryType="cboCountryType_".$i;
			$cboCountry="cboCountry_".$i;
			
			$size_id=str_replace("'",'',$$txt_size_id);
			$size_ratio=$sizeRatioArr[$size_id];
			$size_qty=$sizeQtyArr[$size_id];
			
			$marker_qty=0;
			$lay_balance=str_replace("'",'',$$txt_lay_balance);
			
			if($size_qty>0)
			{
				//$last_rmg_no=$bundle_no_array[str_replace("'",'',$$cboCountryType)][str_replace("'",'',$$cboCountry)]['last_rmg'];
				if($size_wise_repeat_cut_no==1)
				{
					$last_rmg_no=$bundle_no_array[$size_id];
				}
				
				$srange=0; $erange=$last_rmg_no; $bl_size_qty=$size_qty; $data='';
				$bundle_per_size=ceil($size_qty/str_replace("'","",$bundle_per_pcs));
				for($k=1; $k<=$bundle_per_size; $k++)
				{ 
					if($lay_balance>$bundle_per_pcs) 
					{
						$bundle_qty=$bundle_per_pcs;
					}
					else 
					{
						$bundle_qty=$lay_balance;
					}
					
					$roll_no=''; $roll_id='';
					foreach($roll_no_arr as $rollId=>$rollNo)
					{
						if($lay_balance>0)
						{
							$blRollQty=$rollsizeBl[$size_id][$rollId];
							//echo $bundle_qty."**".$blRollQty."**".$rollId."**".$k."\n";
							if($blRollQty>0)
							{
								$roll_id=$rollId; $roll_no=$rollNo;
								if($blRollQty>=$bundle_qty)
								{
									$rollsizeBl[$size_id][$rollId]-=$bundle_qty;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty-1;
									$tot_bundle_qty+=$bundle_qty;
									$bl_size_qty-=$bundle_qty;
									$marker_qty+=$bundle_qty;
									
									$lay_balance-=$bundle_qty;
									$sizeQtyArr[$size_id]-=$bundle_qty;
									
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$$txt_size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty.",".$$cboCountryType.",".$$cboCountry.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$bundle_id=$bundle_id+1;
									break;
								}
								else
								{
									$bundle_qty2=$rollsizeBl[$size_id][$rollId];
									$rollsizeBl[$size_id][$rollId]=0;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty2-1;
									$tot_bundle_qty+=$bundle_qty2;
									$bl_size_qty-=$bundle_qty2;
									//$bundle_qty-=$bundle_qty2;
									
									$lay_balance-=$bundle_qty2;
									$sizeQtyArr[$size_id]-=$bundle_qty2;
									
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$$txt_size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty2.",".$$cboCountryType.",".$$cboCountry.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$marker_qty+=$bundle_qty2;
									$bundle_id=$bundle_id+1;
								}
							}
						}
					}
				}
			}
			//echo "insert into ppl_cut_lay_bundle($field_array_bundle)values".$data_array_bundle;die;

			if($data_array!="") $data_array.= ",";
			$data_array.="(".$id.",".$mst_id.",".$dtls_id.",".$color_id.",".$$txt_size_id.",0,".$marker_qty.",".$$cboCountryType.",".$$cboCountry.",".$size_wise_repeat_cut_no.",".$user_id.",'".$pc_date_time."')";
			$id=$id+1;
		}*/
		
		//echo "10**insert into ppl_cut_lay_bundle($field_array_bundle)values".$data_array_bundle;die;
		//echo "10**insert into ppl_cut_lay_size($field_array)values".$data_array;die;
		$rID=sql_insert("ppl_cut_lay_size",$field_array,$data_array,0);
		$rID_size=sql_insert("ppl_cut_lay_size_dtls",$field_array_size,$data_array_size,0);
		//echo "10**insert into ppl_cut_lay_roll_dtls($field_array_roll_dtls) values".$data_array_roll_dtls;die;
		$rID2=sql_insert("ppl_cut_lay_bundle",$field_array_bundle,$data_array_bundle,0);
		$rID3=sql_insert("ppl_cut_lay_roll_dtls",$field_array_roll_dtls,$data_array_roll_dtls,0);
		$field_array_up="marker_qty*updated_by*update_date";
		$data_array_up="".$to_marker_qty."*'".$user_id."'*'".$pc_date_time."'";
		$rID4=sql_update("ppl_cut_lay_dtls",$field_array_up,$data_array_up,"id",$dtls_id,0); 
		//echo "10**".$rID.$rID_size.$rID2.$rID3.$rID4;die;
		
		$sql="select sum(plan_cut_qnty) as plan_qty from  wo_po_color_size_breakdown where po_break_down_id=".$order_id." and item_number_id=".$gmt_id." and color_number_id=".$color_id." and status_active=1 group by po_break_down_id,item_number_id,color_number_id ";
		$result=sql_select($sql);
		foreach($result as $row)
		{
			$plan_qty=$row[csf("plan_qty")];
		}
		$sql_marker="select sum(marker_qty) as mark_qty from  ppl_cut_lay_dtls where order_id=".$order_id." and gmt_item_id=".$gmt_id." and color_id=".$color_id." and status_active=1";
		$result=sql_select($sql_marker);
		foreach($result as $rows)
		{
			$total_marker_qty=$rows[csf("mark_qty")];
		}
		$lay_balance=$plan_qty-$total_marker_qty;
		
		if($db_type==0)
		{
			if($rID && $rID_size && $rID2 && $rID3 && $rID4)
			{
				mysql_query("COMMIT");  
				echo "0**".$mst_id."**".$dtls_id."**".substr($updtae_id,0,-1)."**".$plan_qty."**".$total_marker_qty."**".$lay_balance."**".$size_wise_repeat_cut_no;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		else if($db_type==2 || $db_type==1)
		{
			if($rID && $rID_size && $rID2 && $rID3 && $rID4)
			{
				oci_commit($con);  
				echo "0**".$mst_id."**".$dtls_id."**".substr($update_id,0,-1)."**".$plan_qty."**".$total_marker_qty."**".$lay_balance."**".$size_wise_repeat_cut_no;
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
		
		$cutting_qc_no= return_field_value("cutting_qc_no"," pro_gmts_cutting_qc_mst","cutting_no='".$cut_no."'");
		$cutData=sql_select("select cut_num_prefix_no, job_no from ppl_cut_lay_mst where cutting_no = '".$cut_no."'");
		//$cut_on_prifix = return_field_value("cut_num_prefix_no","ppl_cut_lay_mst","cutting_no = '".$cut_no."'");
		$cut_on_prifix=$cutData[0][csf('cut_num_prefix_no')];
		$job_no=$cutData[0][csf('job_no')];
		//echo $cutting_qc_no;die;
		if($cutting_qc_no!="") { echo "200**".$mst_id."**".$dtls_id."**".$cutting_qc_no; die;}
		
		$delete=execute_query("delete from ppl_cut_lay_size where mst_id=".$mst_id." and dtls_id=".$dtls_id."",0);
		$delete_size=execute_query("delete from ppl_cut_lay_size_dtls where mst_id=".$mst_id." and dtls_id=".$dtls_id."",0);
		$delete_bundle=execute_query("delete from ppl_cut_lay_bundle where mst_id=".$mst_id." and dtls_id=".$dtls_id."",0);
		$delete_roll=execute_query("delete from ppl_cut_lay_roll_dtls where mst_id=".$mst_id." and dtls_id=".$dtls_id."",0);

		$sizeRatioArr=array(); $sizeQtyArr=array(); $sizeQtyArrForC=array();
		$id_size=return_next_id("id", "ppl_cut_lay_size_dtls", 1);	
		$field_array_size="id,mst_id,dtls_id,color_id,size_id,size_ratio,marker_qty,bundle_sequence,inserted_by,insert_date";
		for($i=1; $i<=$size_row_num; $i++)
		{
			$hidden_sizef_id="hidden_sizef_id_".$i;
			$txt_layf_balance="txt_layf_balance_".$i;
			$txt_sizef_ratio="txt_sizef_ratio_".$i;
			$txt_sizef_qty="txt_sizef_qty_".$i;
			$bundle_sequence="txt_bundle_".$i;

			if(str_replace("'",'',$$txt_sizef_qty)>0)
			{
				if(str_replace("'",'',$$bundle_sequence)>0)
				{
					$seq=str_replace("'",'',$$bundle_sequence);
				}
				else
				{
					$max_seq++;
					$seq=$max_seq;
				}
				
				$dataSize=$mst_id.",".$dtls_id.",".$color_id.",".$$hidden_sizef_id.",".$$txt_sizef_ratio.",".$$txt_sizef_qty.",".$seq;
				$data_array_up[$seq]=$dataSize;
				
				$sizeRatioArr[str_replace("'",'',$$hidden_sizef_id)]=str_replace("'",'',$$txt_sizef_ratio);
				$sizeQtyArr[str_replace("'",'',$$hidden_sizef_id)]=str_replace("'",'',$$txt_sizef_qty);
				$sizeQtyArrForC[str_replace("'",'',$$hidden_sizef_id)]=str_replace("'",'',$$txt_sizef_qty);
			}
		}
		
		ksort($data_array_up);
		foreach($data_array_up as $sequence=>$data)
		{
			if($data_array_size!="") $data_array_size.= ",";
			$data_array_size.="(".$id_size.",".$data.",".$user_id.",'".$pc_date_time."')";
			$id_size++; 
		}
		
		$roll_size_arr=array(); $roll_no_arr=array(); $rollsizeBl=array();
		$rollDatas=explode("|",$roll_data);
		$rollDtls_id=return_next_id("id", "ppl_cut_lay_roll_dtls",1);
		$field_array_roll_dtls="id,mst_id,dtls_id,roll_id,roll_no,roll_wgt,plies,size_id,size_qty,inserted_by,insert_date";
		foreach($rollDatas as $data)
		{
			$datas=explode("=",$data);
			$roll_no=$datas[1];
			$roll_id=$datas[2];
			$roll_wgt=$datas[3];
			$plies=$datas[4];
			
			if($roll_id=="" || $roll_id==0) $roll_id=$rollDtls_id;
			
			$roll_no_arr[$roll_id]=$roll_no;
			foreach($sizeRatioArr as $size_id=>$size_ratio)
			{
				$size_qty=$size_ratio*$plies;
				if($data_array_roll_dtls!="") $data_array_roll_dtls.= ",";
				$data_array_roll_dtls.="(".$rollDtls_id.",".$mst_id.",".$dtls_id.",'".$roll_id."','".$roll_no."','".$roll_wgt."','".$plies."','".$size_id."',".$size_qty.",".$user_id.",'".$pc_date_time."')";
				
				$rollsizeBl[$size_id][$roll_id]=$size_qty;
				$rollDtls_id++;
			}
		}
		
		$bundle_no_array=array(); $last_rmg_no='';
		$bundle_id=return_next_id("id", "ppl_cut_lay_bundle",1);
		$field_array_bundle="id,mst_id,dtls_id,size_id,bundle_num_prefix,bundle_num_prefix_no,bundle_no,number_start,number_end,size_qty,country_type,country_id,roll_id,roll_no,inserted_by,insert_date";
		if($size_wise_repeat_cut_no==1)
		{
			$sql_bundle=sql_select("SELECT size_id, max(number_end) as last_rmg FROM ppl_cut_lay_bundle WHERE mst_id='".$mst_id."' group by size_id");
			foreach($sql_bundle as $row)
			{
				$bundle_no_array[$row[csf('size_id')]]=$row[csf('last_rmg')];
			}
		}
		else
		{
			$last_rmg_no=return_field_value("max(a.number_end) as last_rmg", "ppl_cut_lay_bundle a, ppl_cut_lay_mst b","a.mst_id=b.id and b.job_no='".$job_no."'","last_rmg");
		}
		
		$last_bundle_no=return_field_value("max(bundle_num_prefix_no) as last_prefix", "ppl_cut_lay_bundle","mst_id=$mst_id","last_prefix");
		$update_id=''; $bundle_prif_no=$last_bundle_no; $size_country_array=array(); $country_type_array=array();
		
		$id=return_next_id("id", "ppl_cut_lay_size", 1);	
		$field_array="id,mst_id,dtls_id,color_id,size_id,size_ratio,marker_qty,country_type,country_id,size_wise_repeat,inserted_by,insert_date";
		for($i=1; $i<=$row_num; $i++)
		{
			$txt_size_id="hidden_size_id_".$i;
			$txt_lay_balance="txt_lay_balance_".$i;
			$cboCountryType="cboCountryType_".$i;
			$cboCountry="cboCountry_".$i;
			
			$marker_qty=0;
			$size_id=str_replace("'",'',$$txt_size_id);
			$lay_balance=str_replace("'",'',$$txt_lay_balance);
			$size_qty=$sizeQtyArrForC[$size_id];
			$country_type_array[str_replace("'",'',$$cboCountry)]=str_replace("'",'',$$cboCountryType);
			
			if($size_qty>0)
			{
				if($size_qty>$lay_balance) 
				{
					$marker_qty=$lay_balance; 
					$sizeQtyArrForC[$size_id]-=$marker_qty;
				}
				else 
				{
					$marker_qty=$size_qty;
					$sizeQtyArrForC[$size_id]=0;
				}
				$size_country_array[$size_id][str_replace("'",'',$$cboCountry)]+=$marker_qty;
				
				if($data_array!="") $data_array.= ",";
				$data_array.="(".$id.",".$mst_id.",".$dtls_id.",".$color_id.",".$$txt_size_id.",0,".$marker_qty.",".$$cboCountryType.",".$$cboCountry.",".$size_wise_repeat_cut_no.",".$user_id.",'".$pc_date_time."')";
				$id=$id+1;
			}
		}
		//print_r($sizeQtyArr);die;
		//echo "10**";
		foreach($sizeQtyArr as $size_id=>$size_qty)
		{
			if($size_wise_repeat_cut_no==1)
			{
				$last_rmg_no=$bundle_no_array[$size_id];
			}
			
			$erange=$last_rmg_no;	
			foreach($size_country_array[$size_id] as $country_id=>$size_country_qty)
			{
				$srange=0; $bl_size_qty=$size_country_qty;
				$bundle_per_size=ceil($size_country_qty/str_replace("'","",$bundle_per_pcs));
				for($k=1; $k<=$bundle_per_size; $k++)
				{
					$roll_no=''; $roll_id='';
					foreach($roll_no_arr as $rollId=>$rollNo)
					{
						if($bl_size_qty>0)
						{
							$blRollQty=$rollsizeBl[$size_id][$rollId];
							if($bl_size_qty>$bundle_per_pcs) 
							{
								$bundle_qty=$bundle_per_pcs;
							}
							else 
							{
								$bundle_qty=$bl_size_qty;
							}
							
							//echo $bl_size_qty."**".$k."\n";
							if($blRollQty>0)
							{
								$roll_id=$rollId; $roll_no=$rollNo;
								if($blRollQty>=$bundle_qty)
								{
									$rollsizeBl[$size_id][$rollId]-=$bundle_qty;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty-1;
									$tot_bundle_qty+=$bundle_qty;
									$bl_size_qty-=$bundle_qty;
									
									$country_type=$country_type_array[$country_id];
									
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty.",'".$country_type."',".$country_id.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$bundle_id=$bundle_id+1;
									break;
								}
								else
								{
									$bundle_qty2=$rollsizeBl[$size_id][$rollId];
									$rollsizeBl[$size_id][$rollId]=0;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty2-1;
									$tot_bundle_qty+=$bundle_qty2;
									$bl_size_qty-=$bundle_qty2;
									
									$country_type=$country_type_array[$country_id];
									
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty2.",'".$country_type."',".$country_id.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$bundle_id=$bundle_id+1;
								}
							}
						}
					}
				}
			}
			
			if($data_array!="") $data_array.= ",";
			$data_array.="(".$id.",".$mst_id.",".$dtls_id.",".$color_id.",".$$txt_size_id.",0,".$marker_qty.",".$$cboCountryType.",".$$cboCountry.",".$size_wise_repeat_cut_no.",".$user_id.",'".$pc_date_time."')";
			$id=$id+1;
		}
		
		/*$id=return_next_id("id", "ppl_cut_lay_size", 1);	
		$field_array="id,mst_id,dtls_id,color_id,size_id,size_ratio,marker_qty,country_type,country_id,size_wise_repeat,inserted_by,insert_date";
		for($i=1; $i<=$row_num; $i++)
		{
			$txt_size_id="hidden_size_id_".$i;
			$txt_lay_balance="txt_lay_balance_".$i;
			$cboCountryType="cboCountryType_".$i;
			$cboCountry="cboCountry_".$i;
			
			$size_id=str_replace("'",'',$$txt_size_id);
			$size_ratio=$sizeRatioArr[$size_id];
			$size_qty=$sizeQtyArr[$size_id];
			$marker_qty=0;
			$lay_balance=str_replace("'",'',$$txt_lay_balance);
			//echo "10**".$size_qty."; Id ".$size_id."; C".$$cboCountry."; A".$i."\n";
			if($size_qty>0)
			{
				if($size_wise_repeat_cut_no==1)
				{
					$last_rmg_no=$bundle_no_array[$size_id];
				}
				
				$srange=0; $erange=$last_rmg_no; $bl_size_qty=$size_qty; $data='';
				$bundle_per_size=ceil($size_qty/str_replace("'","",$bundle_per_pcs));
				for($k=1; $k<=$bundle_per_size; $k++)
				{ 
					if($lay_balance>$bundle_per_pcs) 
					{
						$bundle_qty=$bundle_per_pcs;
					}
					else 
					{
						$bundle_qty=$lay_balance;
					}
					
					$roll_no=''; $roll_id='';
					foreach($roll_no_arr as $rollId=>$rollNo)
					{
						if($lay_balance>0)
						{
							$blRollQty=$rollsizeBl[$size_id][$rollId];
							//echo $bundle_qty."**".$blRollQty."**".$rollId."**".$k."\n";
							if($blRollQty>0)
							{
								$roll_id=$rollId; $roll_no=$rollNo;
								if($blRollQty>=$bundle_qty)
								{
									$rollsizeBl[$size_id][$rollId]-=$bundle_qty;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty-1;
									$tot_bundle_qty+=$bundle_qty;
									$bl_size_qty-=$bundle_qty;
									$marker_qty+=$bundle_qty;
									
									$lay_balance-=$bundle_qty;
									$sizeQtyArr[$size_id]-=$bundle_qty;
	
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$$txt_size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty.",".$$cboCountryType.",".$$cboCountry.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$bundle_id=$bundle_id+1;
									break;
								}
								else
								{
									$bundle_qty2=$rollsizeBl[$size_id][$rollId];
									$rollsizeBl[$size_id][$rollId]=0;
									
									$company_sort_name=explode("-",$cut_no);
									$bundle_prif=$company_sort_name[0]."-".$cut_on_prifix;
									$bundle_prif_no=$bundle_prif_no+1;
									$bundle_no=$bundle_prif."-".$bundle_prif_no;
									$srange=$erange+1;
									$erange=$srange+$bundle_qty2-1;
									$tot_bundle_qty+=$bundle_qty2;
									$bl_size_qty-=$bundle_qty2;
									//$bundle_qty-=$bundle_qty2;
									
									$lay_balance-=$bundle_qty2;
									$sizeQtyArr[$size_id]-=$bundle_qty2;
	
									if($data_array_bundle!="") $data_array_bundle.= ",";
									$data_array_bundle.="(".$bundle_id.",".$mst_id.",".$dtls_id.",".$$txt_size_id.",'".$bundle_prif."','".$bundle_prif_no."','".$bundle_no."',".$srange.",".$erange.",".$bundle_qty2.",".$$cboCountryType.",".$$cboCountry.",'".$roll_id."',".$roll_no.",".$user_id.",'".$pc_date_time."')";
									$marker_qty+=$bundle_qty2;
									$bundle_id=$bundle_id+1;
								}
							}
						}
					}
				}
			}
			//echo "10**insert into ppl_cut_lay_bundle($field_array_bundle)values".$data_array_bundle;die;
			if($data_array!="") $data_array.= ",";
			$data_array.="(".$id.",".$mst_id.",".$dtls_id.",".$color_id.",".$$txt_size_id.",0,".$marker_qty.",".$$cboCountryType.",".$$cboCountry.",1,".$user_id.",'".$pc_date_time."')";
			$id=$id+1;
		}*/
		//die;
		//echo "10**insert into ppl_cut_lay_bundle($field_array_bundle)values".$data_array_bundle;die;
		//echo "10**insert into ppl_cut_lay_size($field_array)values".$data_array;die;

		$rID=sql_insert("ppl_cut_lay_size",$field_array,$data_array,0);
		$rID_size=sql_insert("ppl_cut_lay_size_dtls",$field_array_size,$data_array_size,0);
		//echo "10**insert into ppl_cut_lay_bundle($field_array_bundle) values".$data_array_bundle;die;
		$rID2=sql_insert("ppl_cut_lay_bundle",$field_array_bundle,$data_array_bundle,0);
		$rID3=sql_insert("ppl_cut_lay_roll_dtls",$field_array_roll_dtls,$data_array_roll_dtls,0);
		$field_array_up="marker_qty*updated_by*update_date";
		$data_array_up="".$to_marker_qty."*'".$user_id."'*'".$pc_date_time."'";
		$rID4=sql_update("ppl_cut_lay_dtls",$field_array_up,$data_array_up,"id",$dtls_id,0); 
		
		//echo "10**".$rID ."**". $rID_size ."**". $rID2 ."**". $rID3 ."**". $rID4 ."**". $delete ."**". $delete_size ."**". $delete_bundle ."**". $delete_roll;die;	
		$sql="select sum(plan_cut_qnty) as plan_qty from  wo_po_color_size_breakdown where po_break_down_id=".$order_id." and item_number_id=".$gmt_id." and color_number_id=".$color_id." and status_active=1 group by po_break_down_id,item_number_id,color_number_id ";
		$result=sql_select($sql);
		foreach($result as $row)
		{
			$plan_qty=$row[csf("plan_qty")];
		}
		
		$sql_marker="select sum(marker_qty) as mark_qty from  ppl_cut_lay_dtls where order_id=".$order_id." and gmt_item_id=".$gmt_id." and color_id=".$color_id." and status_active=1";
		$result=sql_select($sql_marker);
		foreach($result as $rows)
		{
			$total_marker_qty=$rows[csf("mark_qty")];
		}
		$lay_balance=$plan_qty-$total_marker_qty;
		
		if($db_type==0)
		{
			if($rID && $rID_size && $rID2 && $rID3 && $rID4 && $delete && $delete_size && $delete_bundle && $delete_roll)
			{
				mysql_query("COMMIT");  
				echo "1**".$mst_id."**".$dtls_id."**".substr($update_id,0,-1)."**".$plan_qty."**".$total_marker_qty."**".$lay_balance."**".$size_wise_repeat_cut_no;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		else if($db_type==2 || $db_type==1)
		{
			if($rID && $rID_size && $rID2 && $rID3 && $rID4 && $delete && $delete_size && $delete_bundle && $delete_roll)
			{
				oci_commit($con);  
				echo "1**".$mst_id."**".$dtls_id."**".substr($update_id,0,-1)."**".$plan_qty."**".$total_marker_qty."**".$lay_balance."**".$size_wise_repeat_cut_no;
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
		
	}		
}

if($action=="show_bundle_list_view")
{
	$ex_data= explode("**",$data);
	$mst_id=$ex_data[0];
	$dtls_id=$ex_data[1];
	
	$country_arr=return_library_array("select id, country_name from lib_country",'id','country_name'); 
	$po_country_array=array();
	$sql_query=sql_select("select distinct a.country_id as country_id from wo_po_color_size_breakdown a, ppl_cut_lay_dtls b where a.item_number_id=b.gmt_item_id and a.po_break_down_id=b.order_id and a.color_number_id=b.color_id and b.mst_id=$mst_id and b.id=$dtls_id and a.status_active=1 and a.is_deleted=0");
	$size_details=array(); $sizeId_arr=array(); $shipDate_arr=array();
	foreach($sql_query as $row)
	{
		$po_country_array[$row[csf('country_id')]]=$country_arr[$row[csf('country_id')]];
	}

	?>
    <fieldset style="width:800px">
        <legend>Bundle No and RMG qty details</legend>
        <table cellpadding="0" cellspacing="0" width="780" rules="all" border="1" class="rpt_table" id="tbl_bundle_list_save">
            <thead class="form_table_header">
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>Bundle</th>
                <th></th>
                <th colspan="2">RMG Number</th>
                <th>
                    <input type="hidden" id="hidden_mst_id" name="hidden_mst_id" value="<? echo $mst_id; ?>" />  
                    <input type="hidden" id="hidden_detls_id" name="hidden_detls_id" value="<? echo $dtls_id; ?>" />
                </th>
                <th>Report &nbsp;</th>
            </thead>
            <thead class="form_table_header">
                <th>SL No</th>
                <th>Country Type</th>
                <th>Country Name</th>
                <th rowspan="2">Size</th>
                <th>Roll No</th>
                <th>Bundle No</th>
                <th rowspan="2">Quantity</th>
                <th>From</th>
                <th>To</th>
                <th></th>
                <th width="60"><input type="checkbox" name="check_all"  id="check_all" onClick="check_all_report()"></th>
            </thead>
            <tbody id="trBundleListSave">
            <?
            $sql_size_name=sql_select("select size_id from ppl_cut_lay_size where mst_id=".$mst_id." and dtls_id=".$dtls_id."");
            $size_colour_arr=array();
            foreach($sql_size_name as $asf)
            {
                $size_colour_arr[$asf[csf("size_id")]]=$size_arr[$asf[csf("size_id")]];	
            }

            $bundle_data=sql_select("select a.id,a.bundle_no,a.size_id,a.number_start,a.number_end,a.size_qty,a.update_flag,a.update_value, a.country_type, a.country_id, a.roll_no, a.roll_id from ppl_cut_lay_bundle a where a.mst_id=".$mst_id." and a.dtls_id=".$dtls_id." order by a.id ASC");
            $i=1; 
            foreach($bundle_data as $row)
            { 
                $update_f_value=""; 
                if(str_replace("'","",$row[csf('update_flag')])==1)
                {
                    $update_f_value=explode("**",$row[csf('update_value')]);
                }
            ?>
                <tr id="trBundleListSave_<? echo $i;  ?>">
                    <td align="center"  id="">
                        <input type="text" id="sirialNo_<? echo $i;  ?>" name="sirialNo[]" style="width:25px;" class="text_boxes"  value="<? echo $i;  ?>"  disabled/>
                        <input type="hidden" id="hiddenExtraTr_<? echo $i;  ?>" name="hiddenExtraTr[]"  value="<? echo $i;  ?>"/>                   
                        <input type="hidden" id="hiddenUpdateFlag_<? echo $i; ?>" name="hiddenUpdateFlag[]"  value="<? echo $row[csf('update_flag')];?> "/>
                        <input type="hidden" id="hiddenUpdateValue_<? echo $i; ?>" name="hiddenUpdateValue[]"  value="<? echo $row[csf('update_value')];?> " />
                    </td>
                    <td align="center">	
                        <?
                            echo create_drop_down( "cboCountryTypeB_".$i, 80, $country_type,'', 0, '',$row[csf('country_type')],'',1); 
                        ?>                                          
                        <input type="hidden" id="hiddenCountryTypeB_<? echo $i;  ?>" name="hiddenCountryTypeB[]"  value="<? echo $row[csf('country_type')];?> "/> 
                    </td> 
                    <td align="center">	
                        <?
							 echo create_drop_down("cboCountryB_".$i,80,$po_country_array,'',0,'',$row[csf('country_id')],'',1,'','','','','','','cboCountryB[]');
                        ?> 
                        <input type="hidden" id="hiddenCountryB_<? echo $i;  ?>" name="hiddenCountryB[]"  value="<? echo $row[csf('country_id')];?> " />
                    </td>
                    <td align="center" id="update_sizename_<? echo $i;  ?>">
                        <select name="sizeName[]" id="sizeName_<? echo $i;  ?>" class="text_boxes" style="width:60px; text-align:center;  <? if($update_f_value[1]!="") echo "background-color:#F3F;"; ?> "  disabled  >
                        <?
                        // $l=1;
                        foreach($sql_size_name as $asf)
                        {
                            if($asf[csf("size_id")]==$row[csf('size_id')]) $select_text="selected"; else $select_text="";
                            ?>	
                            <option value="<? echo $asf[csf("size_id")]; ?> " <? echo $select_text;  ?>><? echo $size_arr[$asf[csf("size_id")]]; ?> </option>
                            <?
                            }
                        ?>          
                        </select>
                        <input type="hidden" name="hiddenSizeId[]" id="hiddenSizeId_<? echo $i;  ?>" value="<? echo $row[csf('size_id')];  ?>" />
                    </td>
                    <td align="center">
                    	<input type="text" name="rollNo[]" id="rollNo_<? echo $i;  ?>" value="<? echo $row[csf('roll_no')];  ?>" class="text_boxes"  style="width:50px;  text-align:center" disabled/>
                        <input type="hidden" name="rollId[]" id="rollId_<? echo $i; ?>" value="<? echo $row[csf('roll_id')]; ?>"/>
                    </td>
                    <td align="center">
                    	<input type="text" name="bundleNo[]" id="bundleNo_<? echo $i;  ?>" value="<? echo $row[csf('bundle_no')];  ?>" class="text_boxes"  style="width:70px;  text-align:center" disabled/>
                    </td>
                    <td align="center">
                        <input type="text" name="bundleSizeQty[]" id="bundleSizeQty_<? echo $i;  ?>" onKeyUp="bundle_calclution()" value="<? echo $row[csf('size_qty')];  ?>"  style="width:50px; text-align:right; <? if($update_f_value[0]!="") echo "background-color:#F3F;"; ?>"  class="text_boxes"  disabled/>
                        <input type="hidden" name="hiddenSizeQty[]" id="hiddenSizeQty_<? echo $i;  ?>" value="<? echo $row[csf('size_qty')];  ?>"  style="width:50px; text-align:right" class="text_boxes"  disabled/>
                    </td>
                    <td align="center">
                    	<input type="text" name="rmgNoStart[]" id="rmgNoStart_<? echo $i;  ?>" value="<? echo $row[csf('number_start')];  ?>" style="width:50px; text-align:right" class="text_boxes"  disabled />
                    </td>
                    <td align="center">
                    	<input type="text" name="rmgNoEnd[]" id="rmgNoEnd_<? echo $i;  ?>" value="<? echo $row[csf('number_end')];  ?>" style="width:50px; text-align:right" class="text_boxes"  disabled/>
                    </td>
                    <td align="center">
                        <input type="button" value="+" name="addButton[]" id="addButton_<? echo $i;  ?>" style="width:30px" class="formbuttonplasminus" onClick="fnc_addRow('<? echo $i;  ?>','<? echo $i;  ?>')"/>
                        <input type="button" value="Adj." name="rowUpdate[]" id="rowUpdate_<? echo $i;  ?>" style="width:50px" class="formbuttonplasminus" onClick="fnc_updateRow('<? echo $i;  ?>')"/>
                    </td>
                    <td align="center">
                        <input id="chk_bundle_<? echo $i;  ?>" type="checkbox" name="chk_bundle" >
                        <input type="hidden" id="hiddenid_<? echo $i; ?>" name="hiddenid_<? echo $i; ?>" value="<? echo $row[csf('id')];  ?>" style="width:15px;" class="text_boxes"/>
                    </td>
                </tr>
            <?
            $i++;
            }
            ?>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" width="700">
            <tr>
                <td colspan="10" align="center" class="button_container">
                    <? echo load_submit_buttons( $permission, "fnc_cut_lay_bundle_info", 1,0,"clear_size_form()",1);?>
                </td>
            </tr>
        </table>
    </fieldset>
    <?
	exit();
}
if($action=="cut_lay_bundle_print")
{
    extract($_REQUEST);
	$data=explode('*',$data);
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$company_short_arr=return_library_array( "select id, company_short_name from lib_company", "id", "company_short_name"  );
	$color_library=return_library_array( "select id, color_name from lib_color", "id", "color_name"  );
	$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
	$po_number_library=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number"  );
	
	$sql="select a.cut_num_prefix_no, a.table_no,a.cutting_no, a.job_no, a.entry_date,a.marker_length, a.marker_width ,a.fabric_width, a.gsm, b.order_id,b.color_id,b.gmt_item_id,b.plies,b.marker_qty ,b.order_qty from ppl_cut_lay_mst a, ppl_cut_lay_dtls b where a.id='$data[1]' and a.company_id='$data[0]' and b.id='$data[2]' ";
	//print_r($table_no_library);die;
	$dataArray=sql_select($sql);
	$sql_buyer=sql_select("select buyer_name from wo_po_details_master where job_no='".$dataArray[0][csf('job_no')]."' and company_name=$data[0]  ");
	$cut_no_prifix=$dataArray[0][csf('cut_num_prefix_no')];
	$cut_no=$company_short_arr[$data[0]]."-".$cut_no_prifix;
?>
<div style="width:1100px; ">
    <table width="900" cellspacing="0" align="center">
         <tr>
            <td colspan="6" align="center" style="font-size:xx-large"><strong><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr>
            <td colspan="6" align="center" style="font-size:x-large"><strong><u>Lay and Bundle Information</u></strong></td>
        </tr>
         <tr>
        	<td width="120"><strong>Cut No:</strong></td><td width="160"><? echo $cut_no; ?></td>
            <td width="120"><strong>Table No :</strong></td> <td width="160"><?  echo $table_no_library[$dataArray[0][csf('table_no')]]; ?></td>
            <td width="120"><strong>Job No :</strong></td> <td width="160"><? echo $dataArray[0][csf('job_no')]; ?></td>
        </tr>
         <tr>
			<td><strong>Buyer:</strong></td> <td width="160"><? echo $buyer_library[$sql_buyer[0][csf('buyer_name')]]; ?></td>
            <td><strong>Order No :</strong></td> <td width="160"><? echo $po_number_library[$dataArray[0][csf('order_id')]]; ?></td>
             <td><strong>Order qty:</strong></td> <td width="160"><? echo $dataArray[0][csf('order_qty')]; ?></td>
        </tr>
         <tr>
			 <td><strong>Gmt Item:</strong></td> <td width="160"><? echo $garments_item[$dataArray[0][csf('gmt_item_id')]]; ?></td>
             <td><strong>Color :</strong></td><td width="160"><? echo$color_library[$dataArray[0][csf('color_id')]]; ?></td>
             <td><strong>Marker Length :</strong></td><td width="160"><? echo $dataArray[0][csf('marker_length')]; ?></td>
        </tr>
        <tr>
             <td><strong>Marker Width :</strong></td><td width="160"><? echo $dataArray[0][csf('marker_width')]; ?></td>
            <td><strong>Fabric Width:</strong></td><td width="160"><? echo $dataArray[0][csf('fabric_width')]; ?></td>
              <td><strong>Gsm:</strong></td> <td width="160"><? echo $dataArray[0][csf('gsm')]; ?></td>
        </tr>
        <tr  height="">
              <td><strong>Plies:</strong></td> <td width="160"><? echo $dataArray[0][csf('plies')]; ?></td>
             <td><strong>Cut Date:</strong></td><td width="160"><? echo $dataArray[0][csf('entry_date')]; ?></td>
             <td  align="left" colspan="2" id="barcode_img_id"></td>
        </tr>
    </table>
        <br>
     <script type="text/javascript" src="../../../js/jquery.js"></script>
     <script type="text/javascript" src="../../../js/jquerybarcode.js"></script>
     <script>

			function generateBarcode( valuess ){
				   
					var value = valuess;
					var btype = 'code39';
					var renderer ='bmp';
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
					 value = {code:value, rect: false};
					$("#barcode_img_id").show().barcode(value, btype, settings);
				} 
			   generateBarcode('<? echo $dataArray[0][csf('cutting_no')]; ?>');
	 </script>
	<div style="width:1000px;">
    <table align="center" cellspacing="0" width="700"  border="1" rules="all" class="rpt_table" >
                      <thead bgcolor="#dddddd" align="center">
                              <th ></th>
                              <th colspan="2"></th>
                              <th >Bundle</th>
                              <th  colspan="2">RMG Number</th>
                              <th ></th>
                      </thead>
                      <thead bgcolor="#dddddd" align="center">
                              <th width="80">SL No</th>
                              <th width="140">Cut No</th>
                              <th width="140">Bundle No</th>
                              <th width="80">Quantity</th>
                              <th width="80">From</th>
                              <th width="80">To</th>
                              <th width="80" rowspan="2" >Size</th>
                        </thead>
                        <tbody> 
                        <?  
						//echo "select DISTINCT a.size_id from  ppl_cut_lay_size a where  a.mst_id='$data[1]' and a.dtls_id='$data[2]'  order by a.size_id ASC";die;
						// $bundle_data=sql_select("select DISTINCT a.id,a.bundle_no,a.size_id,a.number_start,a.number_end,a.size_qty from ppl_cut_lay_bundle a, ppl_cut_lay_size b where a.mst_id=b.mst_id and a.dtls_id=b.dtls_id and a.size_id=b.size_id and a.mst_id=".$mst_id." and a.dtls_id=".$details_id."  order by a.id ASC");
						
						
						     $size_data=sql_select("select DISTINCT a.id,a.size_id,a.bundle_sequence,a.marker_qty from  ppl_cut_lay_size_dtls a where  a.mst_id='$data[1]' and a.dtls_id='$data[2]'  order by a.bundle_sequence ASC");    
						    $j=1;
							 foreach($size_data as $size_val)
							  {
								
                               $bundle_data=sql_select("select DISTINCT a.id,a.bundle_no as bundle_no,a.bundle_num_prefix_no,a.size_id,a.number_start,a.number_end,a.size_qty from ppl_cut_lay_bundle a  where  a.mst_id='$data[1]' and a.dtls_id='$data[2]' and a.size_id=".$size_val[csf('size_id')]."  order by a.id ASC");
                                foreach($bundle_data as $row)
								   { 
								   $bundle_prifix=explode('-',$row[csf('bundle_no')]); 
						?>
								   <tr>
									   <td align="center"><? echo $j;  ?></td>
                                       <td align="center"><? echo $cut_no;   ?></td>
									   <td align="center"><? echo $bundle_prifix[2]; //$row[csf('bundle_num_prefix_no')];  ?></td>
									   <td align="center"><? echo $row[csf('size_qty')];  ?></td>
									   <td align="center"><? echo $row[csf('number_start')];  ?></td>
									   <td align="center"><? echo $row[csf('number_end')];  ?></td>
									   <td align="center"><? echo $size_arr[$row[csf('size_id')]];  ?></td>
									   </tr>
					    <?
								   $j++;
								  }
								$total_marker_qty+=$size_val[csf('marker_qty')];
						?>		  
						         <tr bgcolor="#eeeeee">
									   <td align="center"></td>
									   <td  colspan="4" align="right">  <? echo $size_arr[$row[csf('size_id')]]; ?> Size Total</td>
									  
									   <td align="center"><? echo $size_val[csf('marker_qty')];  ?></td>
									   <td align="center"></td>
									   </tr>		  
						<?	  
							   }
                       	?>
                                   <tr bgcolor="#BBBBBB">
									   <td align="center"></td>
									   <td  colspan="4"  align="right"> Total marker qty</td>
									  
									   <td align="center"><? echo $total_marker_qty;  ?></td>
									   <td align="center"></td>
									   </tr>
              </tbody>
      </table>
        <br>
		 <?
            echo signature_table(9, $data[0], "900px");
         ?>
      </div>
   </div> 
     <?
	 exit(); 
}
if($action=="job_search_popup")
{
  	echo load_html_head_contents("Batch Info","../../../", 1, 1, '','1','');
	extract($_REQUEST);
	
?>
	<script>
		function js_set_order(strCon ) 
		{
		document.getElementById('hidden_job_no').value=strCon;
		parent.emailwindow.hide();
		}
    </script>
</head>
<body>
<div align="center" style="width:100%; overflow-y:hidden;" >
<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table width="980" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
            <thead>
                <tr>                	 
                    <th width="150">Company name</th>
                    <th width="150">Buyer name</th>
                    <th width="100">Job No</th>
                    <th width="100">Order No</th>
                    <th width="220">Date Range</th>
                    <th width="140"><input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton"  /></th>           
                </tr>
            </thead>
            <tbody>
                <tr>                    
                    <td>
                          <? 
                               echo create_drop_down( "cbo_company_name", 150, "select id,company_name from lib_company comp where status_active=1 and is_deleted=0  order by company_name","id,company_name", 1, "-- Select Company --", $cbo_company_id, "",1);
                         ?>
                    </td>
                    <td align="center" width="150">
                             <?  
							   $sql="select a.id,a.buyer_name from lib_buyer a, lib_buyer_tag_company b where a.id=b.buyer_id and b.tag_company=$cbo_company_id order by a.buyer_name";
							echo create_drop_down( "cbo_buyer_name", 140,$sql,"id,buyer_name", 1, "-- Select --", 0, "", 0,"5,6,7","","","" );
                            ?>
                            <input type="hidden" id="hidden_job_qty" name="hidden_job_qty" />
                            <input type="hidden" id="hidden_sip_date" name="hidden_sip_date" />
                            <input type="hidden" id="hidden_prifix" name="hidden_prifix" />
                            <input type="hidden" id="hidden_job_no" name="hidden_job_no" />
                    </td>
                    <td width="100">
                          <input style="width:100px;" type="text"  class="text_boxes"   name="txt_job_prifix" id="txt_job_prifix"  />
                      </td>
                      <td width="100">
                          <input style="width:120px;" type="text"  class="text_boxes"   name="txt_po_no" id="txt_po_no"  />
                      </td>
                    <td align="center">
                           <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:100px" placeholder="From Date" />
                           <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:100px" placeholder="To Date" />
                    </td>
                    <td align="center">
                         <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_name').value+'_'+document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_job_prifix').value+'_'+document.getElementById('cbo_year_selection').value+'_'+document.getElementById('txt_po_no').value, 'create_job_search_list_view', 'search_div', 'cut_and_lay_roll_wise_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />				
                    </td>
            </tr>
        		<tr>                  
            	<td align="center" height="40" valign="middle" colspan="6">
					<? echo load_month_buttons(1);  ?>
                </td>
            </tr>   
            </tbody>
         </tr>         
        </table> 
          <div align="center" valign="top" id="search_div"> </div>  
        </form>
</div>    
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}
if($action=="create_job_search_list_view")
{
	
    $ex_data = explode("_",$data);
	$company = $ex_data[0];	
	$buyer = $ex_data[1];
	$from_date = $ex_data[2];
	$to_date = $ex_data[3];
	$job_prifix= $ex_data[4];
	$job_year = $ex_data[5];
	$po_no = $ex_data[6];
	$job_cond="";
	
	if(str_replace("'","",$company)=="") $conpany_cond=""; else $conpany_cond="and b.company_name=".str_replace("'","",$company)."";
	if(str_replace("'","",$buyer)==0) $buyer_cond=""; else $buyer_cond="and b.buyer_name=".str_replace("'","",$buyer)."";
    if($db_type==2) $year_cond=" and extract(year from b.insert_date)=$job_year";
    if($db_type==0) $year_cond=" and SUBSTRING_INDEX(b.insert_date, '-', 1)=$job_year";
	if(str_replace("'","",$job_prifix)!="")  $job_cond="and b.job_no_prefix_num=".str_replace("'","",$job_prifix)."  $year_cond";
	if(str_replace("'","",$po_no)!="")  $order_cond="and a.po_number like '%".str_replace("'","",$po_no)."%' "; else $order_cond="";
	if($db_type==0)
	{
		if( $from_date!="" && $to_date!="" ) $sql_cond = " and a.pub_shipment_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."'";
	$sql_order="select b.job_no,b.buyer_name,a.po_number,a.pub_shipment_date,b.style_ref_no,b.job_no_prefix_num as job_prefix,SUBSTRING_INDEX(b.insert_date, '-', 1) as year from wo_po_details_master b,wo_po_break_down a where a.job_no_mst=b.job_no $buyer_cond  $sql_cond $conpany_cond $job_cond $order_cond group by b.buyer_name,b.job_no,a.po_number ";  
	}
	
	if($db_type==2)
	{
	 if( str_replace("'","",$from_date)!="" && str_replace("'","",$to_date)!="" ) 
	  {
		  $sql_cond = " and a.pub_shipment_date  between '".date("j-M-Y",strtotime($from_date))."' and '".date("j-M-Y",strtotime($to_date))."'";
	  }
	
	 
	$sql_order="select b.job_no,b.buyer_name,a.po_number,a.pub_shipment_date,b.style_ref_no,b.job_no_prefix_num as job_prefix,extract(year from b.insert_date) as year from wo_po_details_master b,wo_po_break_down a where a.job_no_mst=b.job_no $buyer_cond  $sql_cond $conpany_cond $job_cond $order_cond group by  b.job_no,b.buyer_name,a.po_number,a.pub_shipment_date,b.style_ref_no,b.job_no_prefix_num, b.insert_date order by  job_no_prefix_num";  
	}
//echo $sql_order;
	$arr=array (3=>$buyer_arr);
	echo create_list_view("list_view", "Job NO,Year,Style Ref,Buyer Name, Orer No,Shipment Date","100,100,150,150,150,150","850","270",0, $sql_order , "js_set_order", "job_no,buyer_name,year", "", 1, "0,0,0,buyer_name,0,0,0", $arr, "job_prefix,year,style_ref_no,buyer_name,po_number,pub_shipment_date", "","setFilterGrid('list_view',-1)") ;	
	
}
//master data save update delete here------------------------------//
if($action=="save_update_delete")
{	 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	if( $operation==0 ) // Insert Here----------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
		$sql_table=return_field_value("id","lib_cutting_table","company_id =$cbo_company_name AND location_id =$cbo_location_name AND floor_id =$cbo_floor_name AND table_no = $txt_table_no");
	   if($sql_table!="")
	   {
		   $tbl_id=$sql_table;
	   }
	   else
	   {
			$tbl_id=return_next_id("id", "lib_cutting_table", 1);
			$field_array_table="id,table_no,company_id,location_id,floor_id,inserted_by,insert_date,status_active,is_deleted";
			$data_array_table="(".$tbl_id.",".$txt_table_no.",".$cbo_company_name.",".$cbo_location_name.",".$cbo_floor_name.",'".$user_id."','".$pc_date_time."',1,0)";
		//$rID=sql_insert("lib_cutting_table",$field_array_table,$data_array_table,0);	
	   }
	   
	  if(str_replace("'","",$update_id)=="")
		   {
				$job_prifix=return_field_value("job_no_prefix_num","wo_po_details_master","job_no=$txt_job_no");
				$sql_prifix=sql_select( "SELECT DISTINCT cut_num_prefix_no FROM ppl_cut_lay_mst WHERE company_id=".$cbo_company_name." and entry_form=77 ORDER BY cut_num_prefix_no DESC ");
				if( count($sql_prifix)>0)
					{
						$cut_no_prifix[]=$sql_prifix[0][csf('cut_num_prefix_no')];
					}
				else
					{
						 $cut_no_prifix[0]=0;	
					}
				$cut_no_prifix[0]+=1;
				$comp_prefix=return_field_value("company_short_name","lib_company", "id=$cbo_company_name");
				$cut_no=str_pad((int) $cut_no_prifix[0],4,"0",STR_PAD_LEFT);
				$new_cutting_number=$comp_prefix."-".$cut_no;
				$new_cutting_prifix=$comp_prefix."-".$job_prifix;
				$id=return_next_id("id", "ppl_cut_lay_mst", 1);	
				$field_array="id,entry_form,cut_num_prefix,cut_num_prefix_no,cutting_no,table_no,job_no,batch_id,company_id,entry_date,start_time,end_date,end_time ,marker_length,marker_width,fabric_width, gsm,width_dia,inserted_by,insert_date,status_active,is_deleted";
				$start_time=str_replace("'","",$txt_in_time_hours).":".str_replace("'","",$txt_in_time_minuties);
				$end_time=str_replace("'","",$txt_out_time_hours).":".str_replace("'","",$txt_out_time_minuties);
				$data_array="(".$id.",77,'".$new_cutting_prifix."',".$cut_no_prifix[0].",'".$new_cutting_number."',".$tbl_id.",".$txt_job_no.",".$txt_batch_no.",".$cbo_company_name.",".$txt_entry_date.",'".$start_time."',".$txt_end_date.",'".$end_time."',".$txt_marker_length.",".$txt_marker_width.",".$txt_fabric_width.",".$txt_gsm.",".$cbo_width_dia.",'".$user_id."','".$pc_date_time."',1,0)";
				//$rID1=sql_insert(" ppl_cut_lay_mst",$field_array,$data_array,0); 
			}
		else
			{
				$field_array="table_no*job_no*batch_id*company_id*entry_date*start_time*entry_date*end_time*marker_length*marker_width*fabric_width*gsm*width_dia*updated_by*update_date";
				$start_time=str_replace("'","",$txt_in_time_hours).":".str_replace("'","",$txt_in_time_minuties);
			    $end_time=str_replace("'","",$txt_out_time_hours).":".str_replace("'","",$txt_out_time_minuties);
				$data_array="".$update_tbl_id."*".$txt_job_no."*".$txt_batch_no."*".$cbo_company_name."*".$txt_entry_date."*'".$start_time."'*,".$txt_end_date."*'".$end_time."'*".$txt_marker_length."*".$txt_marker_width."*".$txt_fabric_width."*".$txt_gsm."*".$cbo_width_dia."*'".$user_id."'*'".$pc_date_time."'";
				//$rID1=sql_update("ppl_cut_lay_mst",$field_array,$data_array,"id",$update_id,0); 
		    }
			
		    $detls_id=return_next_id("id", "ppl_cut_lay_dtls", 1);
		    $field_array1="id, mst_id,order_id,order_cut_no,ship_date,color_id,gmt_item_id,plies,order_qty,roll_data,inserted_by,insert_date,status_active,is_deleted";
			$field_array_up="order_id*order_cut_no*ship_date*color_id*gmt_item_id*plies*order_qty*roll_data*updated_by*update_date";
			$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_id, roll_no, plies, inserted_by, insert_date";
			$id_roll = return_next_id( "id", "pro_roll_details", 1 );
		    $add_comma=0;
			
			//$order_cut_no_arr=return_library_array( "select order_id,max(order_cut_no) as order_cut_no from ppl_cut_lay_dtls group by order_id", "order_id", "order_cut_no"  );
			
			for($i=1; $i<=$row_num; $i++)
			   {
					$cbo_order_id="cboorderno_".$i;
					$txt_ship_date="txtshipdate_".$i;
					$cbocolor="cbocolor_".$i;
					$cbo_gmt_id="cbogmtsitem_".$i;
					$order_qty="txtorderqty_".$i;
					$txt_plics="txtplics_".$i;
					$update_details_id="updateDetails_".$i;
					$order_cut_no="orderCutNo_".$i;
					$rollData="rollData_".$i;
					//$order_cut_no=$order_cut_no_arr[str_replace("'","",$$cbo_order_id)]+1;
					//$order_cut_no_arr[str_replace("'","",$$cbo_order_id)]=$order_cut_no;
					
					if(str_replace("'","",$update_id)!="")
					{
						$master_id=$update_id;
					}
					else
					{
						 $master_id=$id;  
					}
					
					if(str_replace("'",'',$$update_details_id)!="")    
					{ 
						$dtlsId=str_replace("'",'',$$update_details_id); 
					}
					else
					{
						$dtlsId=$detls_id; 
					}
					
					$save_string=explode("**",str_replace("'",'',$$rollData)); $response_data='';
					for($i=0;$i<count($save_string);$i++)
					{
						$roll_dtls=explode("=",$save_string[$i]);
						$barcode_no=$roll_dtls[0];
						$roll_no=$roll_dtls[1];
						$roll_id=$roll_dtls[2];
						$roll_qnty=$roll_dtls[3];
						$plies=$roll_dtls[4];
						
						if(str_replace("'",'',$$roll_maintained)!=1) $roll_id=$id_roll;
						
						$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_id, roll_no, plies, inserted_by, insert_date";
						if($data_array_roll!="") $data_array_roll.= ",";
						$data_array_roll.="(".$id_roll.",".$barcode_no.",".$master_id.",".$dtlsId.",".$$cbo_order_id.",77,'".$roll_qnty."','".$roll_id."','".$roll_no."','".$plies."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
						$response_data.=$barcode_no."=".$roll_no."=".$roll_id."=".$roll_qnty."=".$plies."**";
						$id_roll = $id_roll+1;
					}
					
					$response_data=substr($response_data,0,-2);
					
					/*if(str_replace("'","",$update_id)!="")
						  {
							 $master_id=$update_id;
						  }
					 else
						  {
							 $master_id=$id;  
						  }*/
					
					if(str_replace("'",'',$$update_details_id)!="")  
						  {
								$updateID_array[]=str_replace("'",'',$$update_details_id); 
								$data_array_up[str_replace("'",'',$$update_details_id)]=explode("*",("".$$cbo_order_id."*".$$cbo_order_id."*".$$txt_ship_date."*".$$cbocolor."*".$$cbo_gmt_id."*".$$txt_plics."*".$$order_qty."*'".$response_data."'*'".$user_id."'*'".$pc_date_time."'*1*0"));
								//$dtlsId=str_replace("'",'',$$update_details_id); 
						  }
					 else
					      {
							   if ($add_comma!=0) $data_array1 .=",";
							   if ($add_comma!=0) $detls_id_array .="_";
								$data_array1.="(".$detls_id.",".$master_id.",".$$cbo_order_id.",".$$order_cut_no.",".$$txt_ship_date.",".$$cbocolor.",".$$cbo_gmt_id.",".$$txt_plics.",".$$order_qty.",'".$response_data."','".$user_id."','".$pc_date_time."',1,0)";   
								$detls_id_array.=$detls_id."#".str_replace("'",'',$$order_cut_no);
								//$detls_id_array.=$detls_id."#".str_replace("'",$$order_cut_no);
								//$dtlsId=$detls_id; 
								$detls_id=$detls_id+1;
								$add_comma++;
						  }
						
		        }
				
			//$detls_id_update.=implode("_",$updateID_array);
			$detls_id_update.=$detls_id_array; $rID=true; $rID2=true; $rID3=true; $rID4=true;
		    if($sql_table=="") 
		    { $rID=sql_insert("lib_cutting_table",$field_array_table,$data_array_table,0);	 }
			
			 if(str_replace("'","",$update_id)=="")
			   {
				$rID1=sql_insert("ppl_cut_lay_mst",$field_array,$data_array,0);    
			   }
			  else
			  {
				$rID1=sql_update("ppl_cut_lay_mst",$field_array,$data_array,"id",$update_id,0);   
			  }
			if(count($updateID_array)>0)
				{
					$rID2=execute_query(bulk_update_sql_statement("ppl_cut_lay_dtls","id",$field_array_up,$data_array_up,$updateID_array),1);
				}
			if(count($data_array1)>0)  
				{
			       $rID3=sql_insert("ppl_cut_lay_dtls",$field_array1,$data_array1,1); 
				}
			
			if($data_array_roll!="")
			{
				$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			}
			
			//echo "10**insert into pro_roll_details( $field_array_roll) values".$data_array_roll;die;
			//echo "10**".$rID ."**". $rID1 ."**". $rID2 ."**". $rID3 ."**". $rID4;die;
			//
			//echo "10**".$rID2;die;
	      if($db_type==0)
		        {
				  if(str_replace("'","",$update_id)=="")
				        {
							if($rID && $rID1 && $rID2 && $rID3 && $rID4)
								{
									mysql_query("COMMIT");  
									echo "0**".str_replace("'","",$id)."**".$new_cutting_number."**".str_replace("'","",$tbl_id)."**".$detls_id_array;
								}
						   else
								{
									mysql_query("ROLLBACK"); 
									echo "10**".$rID;
								}
				          }
				   if(str_replace("'","",$update_id)!="")
					     {
							 if($rID && $rID1 && $rID2 && $rID3 && $rID4)
									{
										mysql_query("COMMIT");  
										echo "0**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_cutting_no)."**".str_replace("'","",$tbl_id)."**".$detls_id_update;
									}
								else
									{
										mysql_query("ROLLBACK"); 
										echo "10**".$rID;
									}
		   			      }
		         }
			else if($db_type==2 || $db_type==1 )
				{
					
				  if(str_replace("'","",$update_id)=="")
				        {
							if($rID && $rID1 && $rID2 && $rID3 && $rID4)
								{
									oci_commit($con);   
									echo "0**".str_replace("'","",$id)."**".$new_cutting_number."**".str_replace("'","",$tbl_id)."**".$detls_id_array;
								}
						   else
								{
									oci_rollback($con);
									echo "10**".$rID;
								}
				          }
				   if(str_replace("'","",$update_id)!="")
					     {
							 if($rID && $rID1 && $rID2 && $rID3 && $rID4)
									{
										oci_commit($con);  
										echo "0**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_cutting_no)."**".str_replace("'","",$tbl_id)."**".$detls_id_update;
									}
								else
									{
										oci_rollback($con); 
										echo "10**".$rID;
									}
		   			      }
				}
			disconnect($con);
			die;
	}	
	else if ($operation==1) // Update Here----------------------------------------------------------
	  {
			$con = connect();		
			if($db_type==0)	{ mysql_query("BEGIN"); }
			$cutting_qc_no= return_field_value("cutting_qc_no"," pro_gmts_cutting_qc_mst","cutting_no=".$txt_cutting_no."");
			if($cutting_qc_no!="") { echo "200**".$cutting_qc_no; die;}
		    $sql_table=return_field_value("id","lib_cutting_table","company_id =$cbo_company_name AND location_id =$cbo_location_name AND floor_id =$cbo_floor_name AND table_no = $txt_table_no");
			$rID=true; $rID2=true; $rID3=true; $rID4=true;
		    if($sql_table!="")
			    {
			    	 $tbl_id=$sql_table;
			    }
			else
				{
					$tbl_id=return_next_id("id", "  lib_cutting_table", 1);
					$field_array_table="id,table_no,company_id,location_id,floor_id,inserted_by,insert_date,status_active,is_deleted";
					$data_array_table="(".$tbl_id.",".$txt_table_no.",".$cbo_company_name.",".$cbo_location_name.",".$cbo_floor_name.",'".$user_id."','".$pc_date_time."',1,0)";
					//echo "insert into  ppl_cut_lay_table_no($field_array_table) values".$data_array_table;
					$rID=sql_insert("lib_cutting_table",$field_array_table,$data_array_table,0);	
				}
			//master table update*********************************************************************
			$field_array="table_no*job_no*batch_id*company_id*entry_date*start_time*end_date*end_time*marker_length*marker_width*fabric_width*gsm*width_dia*updated_by*update_date";
			$start_time=str_replace("'","",$txt_in_time_hours).":".str_replace("'","",$txt_in_time_minuties);
			$end_time=str_replace("'","",$txt_out_time_hours).":".str_replace("'","",$txt_out_time_minuties);
			$data_array="".$tbl_id."*".$txt_job_no."*".$txt_batch_no."*".$cbo_company_name."*".$txt_entry_date."*'".$start_time."'*".$txt_end_date."*'".$end_time."'*".$txt_marker_length."*".$txt_marker_width."*".$txt_fabric_width."*".$txt_gsm."*".$cbo_width_dia."*'".$user_id."'*'".$pc_date_time."'";
			$rID1=sql_update("ppl_cut_lay_mst",$field_array,$data_array,"id",$update_id,0);
		    $detls_id=return_next_id("id", " ppl_cut_lay_dtls", 1);
			$field_array1="id, mst_id,order_id,order_cut_no,ship_date,color_id,gmt_item_id,plies,order_qty,roll_data,inserted_by,insert_date,status_active,is_deleted";
			$field_array_up="order_id*order_cut_no*ship_date*color_id*gmt_item_id*plies*order_qty*roll_data*updated_by*update_date";
			$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_id, roll_no, plies, inserted_by, insert_date";
			$id_roll = return_next_id( "id", "pro_roll_details", 1 );
			$add_comma=0;
			
			$order_cut_no_arr=return_library_array( "select order_id,max(order_cut_no) as order_cut_no from ppl_cut_lay_dtls group by order_id", "order_id", "order_cut_no"  );
			
			for($i=1; $i<=$row_num; $i++)
				{
					$cbo_order_id="cboorderno_".$i;
					$orderCutNo="orderCutNo_".$i;
					$txt_ship_date="txtshipdate_".$i;
					$cbocolor="cbocolor_".$i;
					$cbo_gmt_id="cbogmtsitem_".$i;
					$order_qty="txtorderqty_".$i;
					$txt_plics="txtplics_".$i;
					$order_cut_no="orderCutNo_".$i;
					$update_details_id="updateDetails_".$i;
					$rollData="rollData_".$i;
					
					if(str_replace("'","",$update_id)!="")
					{
						$msster_id=$update_id;
					}
					else
					{
						$msster_id=$id;  
					}
					
					if(str_replace("'",'',$$update_details_id)!="")  
					{ 
						$dtlsId=str_replace("'",'',$$update_details_id);
					}
					else
					{
						$dtlsId=$detls_id; 
					}
					
					$save_string=explode("**",str_replace("'",'',$$rollData)); $response_data='';
					for($i=0;$i<count($save_string);$i++)
					{
						$roll_dtls=explode("=",$save_string[$i]);
						$barcode_no=$roll_dtls[0];
						$roll_no=$roll_dtls[1];
						$roll_id=$roll_dtls[2];
						$roll_qnty=$roll_dtls[3];
						$plies=$roll_dtls[4];
						
						if(str_replace("'",'',$$roll_maintained)!=1) $roll_id=$id_roll;
						
						$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_id, roll_no, plies, inserted_by, insert_date";
						if($data_array_roll!="") $data_array_roll.= ",";
						$data_array_roll.="(".$id_roll.",".$barcode_no.",".$msster_id.",".$dtlsId.",".$$cbo_order_id.",77,'".$roll_qnty."','".$roll_id."','".$roll_no."','".$plies."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
						$response_data.=$barcode_no."=".$roll_no."=".$roll_id."=".$roll_qnty."=".$plies."**";
						$id_roll = $id_roll+1;
					}
					
					 $response_data=substr($response_data,0,-2);
					
					
					if(str_replace("'",'',$$update_details_id)!="")  
						  {
								$updateID_array[]=str_replace("'",'',$$update_details_id); 
								$data_array_up[str_replace("'",'',$$update_details_id)]=explode("_",("".$$cbo_order_id."_".$$order_cut_no."_".$$txt_ship_date."_".$$cbocolor."_".$$cbo_gmt_id."_".$$txt_plics."_".$$order_qty."_'".$response_data."'_'".$user_id."'_'".$pc_date_time."'_1_0"));
								//$dtlsId=str_replace("'",'',$$update_details_id); 
								
								if ($add_comma!=0) $detls_id_array .="_";
								$detls_id_array.=str_replace("'",'',$$update_details_id)."#".str_replace("'",'',$$order_cut_no);
								$add_comma++;
						  }
					 else
					      {
							  //	$order_cut_no=$order_cut_no_arr[str_replace("'","",$$cbo_order_id)]+1;
								//$order_cut_no_arr[str_replace("'","",$$cbo_order_id)]=$order_cut_no;
								
							    if ($add_comma!=0) $data_array1 .=",";
							    if ($add_comma!=0) $detls_id_array .="_";
								$data_array1.="(".$detls_id.",".$msster_id.",".$$cbo_order_id.",".$$order_cut_no.",".$$txt_ship_date.",".$$cbocolor.",".$$cbo_gmt_id.",".$$txt_plics.",".$$order_qty.",'".$response_data."',".$user_id.",'".$pc_date_time."',1,0)";   
								$detls_id_array.=$detls_id."#".str_replace("'",'',$$order_cut_no);
								//$dtlsId=$detls_id; 
								$detls_id=$detls_id+1;
								$add_comma++;
						  }

				  }
				 
				//  echo "10**";
			//$detls_id_update.=implode("_",$updateID_array);
			$detls_id_update.=$detls_id_array;
			if(count($updateID_array)>0)
				{
					$rID2=execute_query(bulk_update_sql_statement("ppl_cut_lay_dtls","id",$field_array_up,$data_array_up,$updateID_array),1);
				}
			if(count($data_array1)>0)  
				{
				   $rID3=sql_insert("ppl_cut_lay_dtls",$field_array1,$data_array1,1); 
				}
				
			$delete_roll=execute_query("delete from pro_roll_details where mst_id=$msster_id and entry_form=77",0);	
			if($data_array_roll!="")
			{
				$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			}
			//echo "10**".$rID ."**". $rID1 ."**". $rID2 ."**". $rID3 ."**". $rID4;die;
			//echo "10**insert into pro_roll_details( $field_array_roll) values".$data_array_roll;die;	
		 if($db_type==0)
			 {
				if($rID && $rID1 && $rID2 && $rID3 && $rID4 && $delete_roll)
				   {
					mysql_query("COMMIT");  
					echo "1**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_cutting_no)."**".str_replace("'","",$tbl_id)."**".$detls_id_update;
					}
				else
				   {
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$txt_cutting_no);
				   }
			 }
			else if($db_type==2 || $db_type==1 )
			  {
					if($rID && $rID1 && $rID2 && $rID3 && $rID4 && $delete_roll)
				   {
					oci_commit($con); 
					echo "1**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_cutting_no)."**".str_replace("'","",$tbl_id)."**".$detls_id_update;
				   }
				else
				   {
					oci_rollback($con);
					echo "10**".str_replace("'","",$txt_cutting_no);
				   }
			  }
			disconnect($con);
			die;
	   }
	else if ($operation==2) // Delete Here----------------------------------------------------------
	{
		
	}		
}

if($action=="cutting_number_popup")
{
  	echo load_html_head_contents("Batch Info","../../../", 1, 1, '','1','');
	extract($_REQUEST);
?>
	<script>
		function js_set_cutting_value(strCon ) 
		{
			
		document.getElementById('update_mst_id').value=strCon;
		parent.emailwindow.hide();
		}
    </script>
</head>
<body>
<div align="center" style="width:100%; overflow-y:hidden;" >


<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table width="950" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
            <thead>
                <tr>                	 
                    <th width="140">Company name</th>
                    <th width="130">Cutting No</th>
                    <th width="130">Job No</th>
                    <th width="130">Order No</th>
                    <th width="250">Date Range</th>
                    <th width="120"><input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton"  /></th>           
                </tr>
            </thead>
            <tbody>
                  <tr>                    
                        <td>
                              <? 
                        
                                   echo create_drop_down( "cbo_company_name", 130, "select id,company_name from lib_company comp where status_active=1 and is_deleted=0  order by company_name","id,company_name", 0, "-- Select Company --",$company_id, "",1);
                             ?>
                        </td>
                      
                        <td align="center" >
                                <input type="text" id="txt_cut_no" name="txt_cut_no" style="width:120px"  class="text_boxes"/>
                                <input type="hidden" id="update_mst_id" name="update_mst_id" />
                        </td>
                        <td align="center">
                               <input name="txt_job_search" id="txt_job_search" class="text_boxes" style="width:120px"  />
                        </td>
                        <td align="center">
                               <input name="txt_order_search" id="txt_order_search" class="text_boxes" style="width:120px"  />
                        </td>
                        <td align="center" width="250">
                               <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:100px" placeholder="From Date" />
                               <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:100px" placeholder="To Date" />
                        </td>
                        <td align="center">
                               <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_name').value+'_'+document.getElementById('txt_cut_no').value+'_'+document.getElementById('txt_job_search').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_year_selection').value+'_'+document.getElementById('txt_order_search').value, 'create_cutting_search_list_view', 'search_div', 'cut_and_lay_roll_wise_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />				
                        </td>
                 </tr>
        		 <tr>                  
                        <td align="center" height="40" valign="middle" colspan="6">
                            <? echo load_month_buttons(1);  ?>
                        </td>
                </tr>   
            </tbody>
         </tr>         
      </table> 
     <div align="center" valign="top" id="search_div"> </div>  
  </form>
</div>    
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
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
    if($db_type==2) { $year_cond=" and extract(year from a.insert_date)=$cut_year"; $year=" extract(year from a.insert_date) as year ";}
    if($db_type==0) {$year_cond=" and SUBSTRING_INDEX(a.insert_date, '-', 1)=$cut_year"; $year=" SUBSTRING_INDEX(a.insert_date, '-', 1) as year ";}
	if(str_replace("'","",$company)==0) $conpany_cond=""; else $conpany_cond="and a.company_id=".str_replace("'","",$company)."";
	if(str_replace("'","",$cutting_no)=="") $cut_cond=""; else $cut_cond="and a.cut_num_prefix_no='".str_replace("'","",$cutting_no)."'  $year_cond";
	if(str_replace("'","",$job_no)=="") $job_cond=""; else $job_cond="and b.job_no_prefix_num='".str_replace("'","",$job_no)."'";
	if(str_replace("'","",$order_no)=="") $order_cond=""; else $order_cond="and c.po_number like '%".trim($order_no)."%' ";
	if( $from_date!="" && $to_date!="" )
	{
		if($db_type==0)
	       {
			      $sql_cond= " and entry_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."'";
		   }
	  if($db_type==2)
	       {
			      $sql_cond= " and entry_date  between '".change_date_format($from_date,'yyyy-mm-dd','-',1)."' and '".change_date_format($to_date,'yyyy-mm-dd','-',1)."'";
		   }
	}
	
	$sql_order="select a.id,a.cut_num_prefix_no, a.table_no, a.job_no, a.batch_id, a.entry_date, a.marker_length, a.marker_width, a.fabric_width,d.order_id,d.color_id,$year FROM ppl_cut_lay_mst a,wo_po_details_master b,wo_po_break_down c,ppl_cut_lay_dtls d where a.id=d.mst_id and a.job_no=b.job_no and b.job_no=c.job_no_mst and c.id=d.order_id and a.entry_form=77 $conpany_cond $cut_cond $job_cond $sql_cond $order_cond order by id";
	$table_no_arr=return_library_array( "select id,table_no  from  lib_cutting_table",'id','table_no');
	$arr=array(2=>$table_no_arr,4=>$order_number_arr,5=>$color_arr);
	echo create_list_view("list_view", "Cut No,Year,Table No,Job No,Order NO,Color,Marker Length,Markar Width,Fabric Width,Entry Date","90,50,60,120,120,100,80,80,80,120","950","270",0, $sql_order , "js_set_cutting_value", "id", "", 1, "0,0,table_no,0,order_id,color_id,0,0,0,0,0", $arr, "cut_num_prefix_no,year,table_no,job_no,order_id,color_id,marker_length,marker_width,fabric_width,entry_date", "","setFilterGrid('list_view',-1)","0,0,0,0,0,0,0,0,0,3") ;
}


if($action=="load_php_mst_form")
{
    $sql_data=sql_select("select b.id as   tbl_id,b.table_no,b.location_id,b.floor_id,a.id,a.job_no,a.company_id,a.entry_date,end_date,a.marker_length,a.marker_width,a.fabric_width,a.gsm,a.width_dia,a.cutting_no,a.batch_id,a.start_time,a.end_time
	from  ppl_cut_lay_mst a, lib_cutting_table b
	where   a.table_no=b.id and a.id=".$data." ");
	
    foreach($sql_data as $val)
	  {
		    $start_time=explode(":",$val[csf("start_time")]);
		    $end_time=explode(":",$val[csf("end_time")]);
			echo "document.getElementById('cbo_company_name').value = '".($val[csf("company_id")])."';\n"; 
			echo "document.getElementById('txt_table_no').value = '".($val[csf("table_no")])."';\n"; 
			echo "$('#txt_entry_date').val('".change_date_format($val[csf("entry_date")])."');\n";  
			echo "$('#txt_end_date').val('".change_date_format($val[csf("end_date")])."');\n"; 
			echo "document.getElementById('txt_marker_length').value  = '".($val[csf("marker_length")])."';\n"; 
			echo "document.getElementById('txt_marker_width').value  = '".($val[csf("marker_width")])."';\n";  
			echo "document.getElementById('txt_fabric_width').value = '".($val[csf("fabric_width")])."';\n";    
			echo "document.getElementById('txt_gsm').value  = '".($val[csf("gsm")])."';\n";
			echo "document.getElementById('cbo_width_dia').value  = '".($val[csf("width_dia")])."';\n";
			echo "document.getElementById('cbo_location_name').value  = '".($val[csf("location_id")])."';\n";  
			echo "document.getElementById('txt_batch_no').value = '".($val[csf("batch_id")])."';\n"; 
			echo "document.getElementById('txt_job_no').value = '".($val[csf("job_no")])."';\n"; 
			echo "document.getElementById('update_tbl_id').value  = '".($val[csf("tbl_id")])."';\n";  
			echo "document.getElementById('update_id').value = '".($val[csf("id")])."';\n";
			echo "document.getElementById('txt_cutting_no').value = '".($val[csf("cutting_no")])."';\n"; 
			echo "document.getElementById('cbo_floor_name').value  = '".($val[csf("floor_id")])."';\n";  
			echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_cut_lay_info',1);\n"; 
			echo "document.getElementById('txt_in_time_hours').value  = '".($start_time[0])."';\n";  
			echo "document.getElementById('txt_in_time_minuties').value = '".($start_time[1])."';\n";
			echo "document.getElementById('txt_out_time_hours').value = '".($end_time[0])."';\n"; 
			echo "document.getElementById('txt_out_time_minuties').value  = '".($end_time[1])."';\n";  
			echo "document.getElementById('cbo_floor_name').value  = '".($val[csf("floor_id")])."';\n"; 
			if($db_type==0){ $insert_year="SUBSTRING_INDEX(b.insert_date, '-', 1) as year";}
if($db_type==2){ $insert_year="extract(year from b.insert_date) as year";}
			$sql=sql_select("select distinct c.id,c.buyer_name,$insert_year from  wo_po_break_down a,wo_po_details_master b,lib_buyer c where  a.job_no_mst=b.job_no and b.job_no='".$val[csf("job_no")]."' and b.buyer_name=c.id and a.status_active=1");
			
			foreach($sql as $row)
			   {
				    echo "document.getElementById('txt_buyer_name').value = '".$row[csf("id")]."';\n"; 
					echo "document.getElementById('txt_job_year').value = '".$row[csf("year")]."';\n";   
			   }
	  }
	  exit();
}

if($action=="order_details_list")
{
	// $sql_gmt_arr="select ";
	 $tbl_row=0;
	 $sql_dtls=sql_select("select a.id,a.order_id,a.ship_date,a.color_id,a.gmt_item_id,a.plies,a.marker_qty,a.order_qty,a.total_lay_qty,a.lay_balance_qty,b.job_no,b.job_year,b.company_id, a.order_cut_no, a.roll_data from ppl_cut_lay_dtls a, ppl_cut_lay_mst b where b.id=a.mst_id and mst_id=".$data." ");
	 foreach($sql_dtls as $val)
	   {
		 	$sql="select sum(plan_cut_qnty) as plan_qty from  wo_po_color_size_breakdown where po_break_down_id=".$val[csf("order_id")]." and item_number_id=".$val[csf("gmt_item_id")]." and color_number_id=".$val[csf("color_id")]." and status_active=1 group by po_break_down_id,item_number_id,color_number_id ";
	$result=sql_select($sql);
	foreach($result as $row)
		{
			$plan_qty=$row[csf("plan_qty")];
		}
		$sql_marker="select sum(marker_qty) as mark_qty from  ppl_cut_lay_dtls where order_id=".$val[csf("order_id")]." and gmt_item_id=".$val[csf("gmt_item_id")]." and color_id=".$val[csf("color_id")]." and status_active=1 group by order_id,gmt_item_id,color_id ";
	$result=sql_select($sql_marker);
		foreach($result as $rows)
		{
		    $total_marker_qty=$rows[csf("mark_qty")];
		}
		$lay_balance=$plan_qty-$total_marker_qty;
		   
		   $tbl_row++;
?>
           <tr class="" id="tr_<? echo $tbl_row; ?>" style="height:10px;">
                <td align="center" id="order_id">
					<?   
					    $update_job_id=explode("-",$val[csf('job_no')]);
						if($update_job_id[2]!="")
						{
						
                         $sql="select id ,job_no_mst,po_number from  wo_po_break_down where job_no_mst='".$val[csf('job_no')]."' and status_active=1";
						}
						else
						{
						  $sql="select a.id,a.po_number from  wo_po_break_down a,wo_po_details_master b where  a. job_no_mst=b.job_no and b.company_name=".$val[csf('company_id')]."  and job_no_prefix_num='".$update_job_id[0]."' and SUBSTRING_INDEX(b.insert_date, '-', 1)='".$val[csf('job_year')]."' and a.status_active=1"; 
							
						}
						//echo $sql;
                        echo create_drop_down( "cboorderno_".$tbl_row, 120, $sql,"id,po_number", 1, "select order", $val[csf('order_id')], "change_data(this.value,this.id)","","");
                    ?>		 
                </td>  
                <td align="center" id="cutNo_<? echo $tbl_row; ?>">
                    <input style="width:70px;" class="text_boxes_numeric" type="text" name="orderCutNo_<? echo $tbl_row; ?>" id="orderCutNo_<? echo $tbl_row; ?>" placeholder="" value="<? echo $val[csf('order_cut_no')]; ?>"  />
                </td>                            
                <td align="center" id="ship_<? echo $tbl_row; ?>">
                        <input style="width:80px;" type="text"   class="datepicker" autocomplete="off"  name="txtshipdate_<? echo $tbl_row; ?>" id="txtshipdate_<? echo $tbl_row; ?>"   value="<? echo change_date_format($val[csf('ship_date')]);?>"readonly/>
                </td>                             
                <td align="center" id="garment_<? echo $tbl_row; ?>">
                     <? 
					
                         $gmt_item_arr=sql_select( "select item_number_id from  wo_po_color_size_breakdown where po_break_down_id='".$val[csf('order_id')]."' and status_active=1  group by item_number_id");
						foreach($gmt_item_arr as $ins)
						{
							if($gmt_item_id!="") $gmt_item_id.=",".$ins[csf("item_number_id")];
							else                 $gmt_item_id=$ins[csf("item_number_id")];
							
						}
                         echo create_drop_down( "cbogmtsitem_".$tbl_row, 120, $garments_item,"", 1, "-- Select Item --", $val[csf('gmt_item_id')], "change_color(this.id,this.value)","",$gmt_item_id);
                     ?>
                </td>
                  <td align="center" id="color_<? echo $tbl_row; ?>">
                     <? 
                         echo create_drop_down( "cbocolor_".$tbl_row, 130, "select distinct a.id,a.color_name from lib_color a,wo_po_color_size_breakdown b where a.id=b.color_number_id and b.po_break_down_id=".$val[csf('order_id')]." and item_number_id=".$val[csf('gmt_item_id')]."","id,color_name", 1, "select color",  $val[csf('color_id')], "change_marker(this.id,this.value)");
                     ?>
                </td>
                <td align="center">
                       <input type="text" name="txtplics_<? echo $tbl_row; ?>"  id="txtplics_<? echo $tbl_row; ?>" class="text_boxes_numeric"  style="width:80px" value="<? echo $val[csf('plies')];?>" placeholder="Double Click" onDblClick="openmypage_roll(<? echo $tbl_row; ?>)"/>
                      <input type="hidden" name="hiddenorder_<? echo $tbl_row; ?>"  id="hiddenorder_<? echo $tbl_row; ?>"  />
                      <input type="hidden" name="updateDetails_<? echo $tbl_row; ?>"  id="updateDetails_<? echo $tbl_row; ?>"  value="<? echo $val[csf('id')]; ?>" />
                      <input type="hidden" name="rollData_<? echo $tbl_row; ?>" id="rollData_<? echo $tbl_row; ?>" class="text_boxes" value="<? echo $val[csf('roll_data')]; ?>" />
                </td>
                <td align="center">
                   	  <input type="text" name="txtsizeratio_<? echo $tbl_row; ?>" id="txtsizeratio_<? echo $tbl_row; ?>" class="text_boxes_numeric" onDblClick="openmypage_sizeNo(this.id);"  placeholder="Browse" style="width:50px" onKeyDown="if (event.keyCode == 13) document.getElementById(this.id).onclick(1)" readonly/>
                </td>
                <td align="center" id="marker_<? echo $tbl_row; ?>">
                      <input type="text" name="txtmarkerqty_<? echo $tbl_row; ?>"  id="txtmarkerqty_<? echo $tbl_row; ?>" class="text_boxes_numeric"  placeholder="Display" style="width:60px" value="<? echo $val[csf('marker_qty')];?>" disabled />
                </td>
                 <td align="center" id="order_<? echo $tbl_row; ?>">
                     <input type="text" name="txtorderqty_<? echo $tbl_row; ?>" id="txtorderqty_<? echo $tbl_row; ?>" class="text_boxes_numeric"  placeholder="Display" style="width:60px"  value="<? echo $plan_qty;?>" disabled/>
                </td>
                 <td align="center">
                     <input type="text" name="txttotallay_<? echo $tbl_row; ?>"  id="txttotallay_<? echo $tbl_row; ?>"class="text_boxes_numeric"  placeholder="Display" style="width:60px" value="<? echo $total_marker_qty;?>" disabled/>
                </td>
                <td align="center">
                     <input type="text" name="txtlaybalanceqty_<? echo $tbl_row; ?>"  id="txtlaybalanceqty_<? echo $tbl_row; ?>" class="text_boxes_numeric"  placeholder="Display" style="width:60px"  value="<? echo $lay_balance;?>" disabled/>
                </td>
                <td width="70">
                     <input type="button" id="increase_<? echo $tbl_row; ?>" name="increase_<? echo $tbl_row; ?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $tbl_row; ?>)" onKeyDown="if (event.keyCode == 13) document.getElementById(this.id).onclick()" />
                    <input type="button" id="decrease_<? echo $tbl_row; ?>" name="decrease_<? echo $tbl_row; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $tbl_row; ?>);" />
                </td>
           </tr>
<?	
		 }
		 exit();
}

if($action=="cut_lay_entry_report_print")
{
    // extract($_REQUEST);
	$data=explode('*',$data);
	
	$sql=sql_select("select id,cut_num_prefix_no,table_no,marker_length,marker_width,fabric_width,gsm,width_dia,batch_id,company_id from ppl_cut_lay_mst where cutting_no='".$data[0]."' ");
	foreach($sql as $val)
		{
			$mst_id=$val[csf('id')];
			$company_id=$val[csf('company_id')];
			$cut_prifix=$val[csf('cut_num_prefix_no')];
			$table_no=$val[csf('table_no')];
			$marker_length=$val[csf('marker_length')];
			$marker_with=$val[csf('marker_width')];
			$fabric_with=$val[csf('fabric_width')];
			$gsm=$val[csf('gsm')];
			$dia_width=$val[csf('width_dia')];
			$txt_batch=$val[csf('batch_id')];
		}
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$comp_name=return_field_value("company_short_name","lib_company", "id=$company_id");
	$sql_buyer_arr=sql_select("select buyer_name,style_ref_no from  wo_po_details_master where job_no='$data[1]'");
	$sql_order=sql_select("select order_id,gmt_item_id,order_qty from ppl_cut_lay_dtls where mst_id='$mst_id'");
	//print_r($sql_order);
	$order_number="";
	 foreach($sql_order as $order_val)
		 { 
		   $item_name=$order_val[csf('gmt_item_id')];
		   $order_qty+=$order_val[csf('order_qty')]; 
		   if($order_number!="")  $order_number.=",".$order_number_arr[$order_val[csf('order_id')]];
		   else  $order_number=$order_number_arr[$order_val[csf('order_id')]];
		 }
	?>
    <div style="width:1100px; position:relative">
    <div style=" width:500; height:200px; position:absolute; left:300px; top:0; ">
                <table width="500" cellspacing="0" align="center">
                    <tr>
                        <td  align="center" style="font-size:xx-large"><strong><? echo $company_library[$company_id]; ?></strong></td>
                    </tr> 
                    <tr>
                        <td  align="center" style="font-size:large"><strong>LAY CHART & CONSUMPTION REPORT</strong></td>
                    </tr>
               </table>
                 
           </div>
    <div style=" width:200; height:40px; position:absolute; right:0; top:50px; ">Date:  ......../......../.......... </div>
    <div style=" width:200; height:60px; position:absolute; right:0; top:90px; " id="barcode_img_id"> </div>
    <div style=" top:80px; width:270; height:200px; position:absolute; left:0; ">
	<table border="1"  cellspacing="0"  width="260"class="rpt_table" rules="all">
         <tr>
              <td width="80">Buyer</td><td width="180" align="center"><? echo $buyer_arr[$sql_buyer_arr[0][csf('buyer_name')]]; ?></td>
         </tr>
         <tr>
              <td>Job No</td><td align="center"> <? echo $data[1]; ?></td>
         </tr>
         <tr>
              <td>Style</td><td align="center"> <? echo $sql_buyer_arr[0][csf('style_ref_no')]; ?></td>
         </tr>
         <tr>
              <td>Item Name</td> <td align="center"><? echo $garments_item[$item_name]; ?></td>
        </tr>
         <tr>
              <td>Order No</td><td align="center"><p> <? echo $order_number; ?></p></td>
         </tr>
         <tr>
              <td>Order Qty</td><td align="right"><? echo $order_qty; ?></td>
         </tr>
    
    </table>
    </div>
  
    <div  style="width:250; position:absolute; height:30px; top:118px; left:280px">
          <table border="1" cellpadding="1" cellspacing="1"   width="220"class="rpt_table" rules="all">
              <tr >
              <td width="170"> CAD Fabric Width/Dia</td><td width="50" align="center" colspan="2"><? echo $fabric_with; ?></td>
             </tr>
          </table>
    </div>
    
    
    
    
   <div  style="width:250; position:absolute; height:30px; top:160px; left:280px">
      <table border="1" cellpadding="1" cellspacing="1"   width="220"class="rpt_table" rules="all">
          <tr >
          <td width="170">CAD GSM</td><td width="50" align="center" colspan="2"><? echo $gsm; ?></td>
         </tr>
      </table>
    </div>
    <div  style="width:300; position:absolute; height:100px; top:280px; left:280px">
      <table border="1" cellpadding="1" cellspacing="1"   width="300"class="rpt_table" rules="all">
          <tr height="20">
          <td width="80">Table No</td>
          <td width="75" align="center"><? echo $table_no_library[$table_no]; ?></td>
          <td width="75" align="center">Batch No </td>
          <td width="80" align="center">Dia(Tube<br>/Open)</td>
         </tr>
         <tr height="30">
          <td width="80">Cutting No</td>
          <td width="75" align="center"><? echo $comp_name."-".$cut_prifix; ?></td>
          <td width="75" align="center">  <? echo $txt_batch; ?></td>
          <td width="80" align="center"> <? echo $fabric_typee[$dia_width]; ?></td>
         </tr>
      </table>
    </div>
    
     <div  style="width:200; position:absolute; height:400px; top:164px; left:580px">
       <table border="1" cellpadding="1" cellspacing="1"   width="200"class="rpt_table" rules="all">
          <tr height="30">
          <td width="90">Sperading Operators</td>
          <td width="100" align="center"></td>
         </tr>
         <tr height="30">
          <td width="">Checked by Marker Man</td>
          <td width="" align="center"></td>
         </tr>
           <tr height="30">
          <td width="90">Cutter Man-1</td>
          <td width="100" align="center"></td>
         </tr>
         <tr height="43">
          <td width="">Cutter Man-2</td>
          <td width="" align="center"></td>
         </tr>
          <tr height="30">
          <td width="">Cutter Man-3</td>
          <td width="" align="center"></td>
         </tr>
      </table>
    </div>
    
    
    <div style=" width:300; position:absolute; top:175px; right:0px; ">
	<table border="1" cellpadding="1" cellspacing="1"   width="300"class="rpt_table" rules="all">
         <tr height="30">
              <td width="100"><strong>Line Q.I</strong></td><td width="200" align="center" colspan="2"></td>
         </tr>
         <tr height="30">
              <td><strong>Jr. DQ.C</strong></td><td align="center" colspan="2"></td>
         </tr>
         <tr height="30">
              <td><strong>Checked By Q.C</strong></td> <td align="center" colspan="2"></td>
        </tr >
         <tr height="30">
              <td>Start Time</td><td align="center" width="100"></td><td align="center" width="100"><strong>Total Time Taken</strong></td>
         </tr >
         <tr height="30">
              <td>End Time</td><td align="center" width="100"></td><td align="center" width="100"></td>
         </tr>
    
    </table>
    </div>
    <div style=" width:270; position:absolute; top:250px;  ">
	<div style=" float:left; text-align:center; margin-top:20px; width:80px;"><Strong>STEP LAY DETAILS</Strong></div>
    <div style=" float:right;width:190px;">
         <div style="  width:90px; background-color:#666666; color:white;"><Strong>Step-1</Strong></div>
        <table border="1" cellpadding="1" cellspacing="1"   width="180"class="rpt_table" rules="all">
         <tr height="30">
              <td width="80">CAD Marker Length</td><td width="80" align="center" ><? echo $marker_length;  ?></td>
         </tr>
         <tr height="30"  >
              <td>CAD Marker Width</td><td align="center" ><? echo $marker_with;  ?></td>
         </tr>
        
    
    </table>
    </div>
    </div>
 </div>
 
     <script type="text/javascript" src="../../../js/jquery.js"></script>
     <script type="text/javascript" src="../../../js/jquerybarcode.js"></script>
     <script>

	function generateBarcode( valuess ){
		   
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
	   generateBarcode('<? echo $data[0]; ?>');
	 </script>
    
    
 <div style=" width:1100px; position:absolute; top:385px; ">
   <style type="text/css">
            .block_div { 
                    width:auto;
                    height:auto;
                    text-wrap:normal;
					font-size:10.5px;
                    vertical-align:bottom;
                    display: block;
                    
                    -webkit-transform: rotate(-90deg);
                    -moz-transform: rotate(-90deg);
            }
          
        </style> 
   <?
 
     $sql_size_ration=sql_select("select a.id,b.size_id,b.size_ratio from   
     ppl_cut_lay_size_dtls b,ppl_cut_lay_dtls a where a.id=b.dtls_id  and a.mst_id=$mst_id and b.status_active=1  and  b.is_deleted=0 and a.status_active=1
     and a.is_deleted=0 ");
	 $detali_data_arr=array();
	 $plice_data_arr=array();
	 $size_id_arr=array();
	 $total_gmt_qty=array();
	 $grand_total=0;
	 $size_qty=0;
	 $size_ratio_arr=array();
	 foreach($sql_size_ration as $size_val)
	 {
	  	$size_ratio_arr[$size_val[csf('id')]][$size_val[csf('size_id')]]=$size_val[csf('size_ratio')];
	 }
	$sql_main_qry=sql_select("select c.id,a.id,a.color_id,c.size_id,c.roll_no,sum(c.roll_wgt) as roll_weight,c.plies,
	sum(c.size_qty) as size_qty,c.roll_id 
	 from   ppl_cut_lay_roll_dtls c,ppl_cut_lay_dtls a 
	 where  a.id=c.dtls_id and a.mst_id=$mst_id and c.status_active=1  and  c.is_deleted=0 and a.status_active=1 and a.is_deleted=0
	 group by c.id,a.id,a.color_id,c.size_id,c.roll_no,c.plies,c.roll_id
	 order by a.id,c.id");
	 $detali_data_arr=array();
	 $plice_data_arr=array();
	 $size_id_arr=array();
	 $total_gmt_qty=array();
	 $grand_total=0;
	 $size_qty=0;
	 foreach($sql_main_qry as $main_val)
	 {
	    $size_id_arr[$main_val[csf('size_id')]]=$main_val[csf('size_id')];
		$plice_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]]['plies']=$main_val[csf('plies')];
		$detali_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]][$main_val[csf('size_id')]]['size']=$main_val[csf('size_id')];
		$detali_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]][$main_val[csf('size_id')]]['marker_qty']=$main_val[csf('size_qty')];
		$total_gmt_qty[$main_val[csf('id')]][$main_val[csf('roll_id')]]['gmt_qty']+=$main_val[csf('size_qty')];
		$grand_total+=$main_val[csf('marker_qty')];
		$size_qty=return_field_value("size_qty","ppl_cut_lay_bundle","mst_id =$mst_id AND dtls_id =".$main_val[csf('id')]." ");
		$plice_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]]['bundle_qty']=$size_qty;
		$plice_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]]['color']=$main_val[csf('color_id')];
		$plice_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]]['roll_no']=$main_val[csf('roll_no')];
		$plice_data_arr[$main_val[csf('id')]][$main_val[csf('roll_id')]]['roll_weight']=$main_val[csf('roll_weight')];
	 } 
 //print_r($plice_data_arr);die;
   $col_span=count($size_id_arr);
   $td_width=450/$col_span;
  
  // echo $td_width;die;
   
   ?>
    <table border="1" cellpadding="1" cellspacing="1"   width="1100"class="rpt_table" rules="all">
          <tr height="30" >
          <td width="30">SL</td>
          <td width="60" align="center">Roll No </td>
          <td width="60" align="center">Roll Kgs </td>
          <td width="50" align="center">Color </td>
          <td width="70"> Plies & Pcs/Bundle</td>
           <td width="80">Particulars</td>
          <td width="470" align="center" colspan="<? echo $col_span; ?>">Size, Ratio and Garments Qty.</td>
          <td width="50" align="center">Total Gmts</td>
          <td width="70" align="center">Per Roll Cons</td>
           <td width="60">Cut Out Faults</td>
          <td width="60" align="center">End of Roll Length</td>
          <td width="60" align="center">Total Unused Length </td>
         </tr>
        <?
		 $i=1;
		  foreach($plice_data_arr as $dtls_id=>$dtls_val)
			  {
				foreach($dtls_val as $plice_id=>$plice_val)
				 {
				 ?>
                 <tr height="20">
                      <td width="" rowspan="4"><? echo $i;  ?></td>
                      <td width="" align="center" rowspan="4"><? echo $plice_val['roll_no']; ?> </td>
                      <td width="" align="center" rowspan="4"><? echo $plice_val['roll_weight']; ?></td>
                      <td width="" align="center" rowspan="4" style="vertical-align:middle"><div class="block_div"><? echo $color_arr[$plice_val['color']];  ?></div></td>
                      <td width="" align="left" rowspan="2"><? echo $plice_val['plies']." Plies";  ?></td>
                       <td width="">Size</td>
                       
                   <?
					  foreach($size_id_arr as $size_id=>$size_val)
						{
					 ?>
						   <td width="<? echo $td_width; ?>" align="center" ><? echo $size_arr[$detali_data_arr[$dtls_id][$plice_id][$size_id]['size']];  ?>	</td>
						 
					 <?
						 }
					 ?>
                      <td width="" align="right" valign="bottom" ></td>
                      <td width="" align="center"></td>
                      <td width=""></td>
                      <td width="" align="center"></td>
                      <td width="" align="center"> </td>
                   </tr>
                   <tr height="20">
                     <td width="">CAD Ratio</td>
               	 <?
				  foreach($size_id_arr as $size_id=>$size_val)
				    {
						$total_size_ratio+=$size_ratio_arr[$dtls_id][$size_id]['size_ratio'];
				 ?>
                       <td width="<? echo $td_width; ?>" align="center" ><? echo $size_ratio_arr[$dtls_id][$size_id]['size_ratio'];  ?>	</td>
                 <?
				     }
                 ?>
                      <td width="" align="right" valign="bottom" ><? echo $total_size_ratio;  ?></td>
                      <td width="" align="center"></td>
                      <td width=""></td>
                      <td width="" align="center"></td>
                      <td width="" align="center"> </td>
                   </tr>
                     <tr height="20">
                       <td width="" align="left" rowspan="2"><?  echo $plice_val['bundle_qty']."/Bundle";  ?></td>
                       <td width=""> Gmts Qty.
</td>
                         <?
						  foreach($size_id_arr as $size_id=>$size_val)
							{
						 ?>
							   <td width="<? echo $td_width; ?>" align="center" ><? echo $detali_data_arr[$dtls_id][$plice_id][$size_id]['marker_qty'];  ?>	</td>
							 
						 <?
							 }
						 ?> 
                      <td width="" align="right" valign="bottom" ><? echo $total_gmt_qty[$plice_id]['gmt_qty'];  ?></td> 
					  <td width="" align="center"></td>
                      <td width=""></td>
                      <td width="" align="center"></td>
                      <td width="" align="center"> </td>
                   </tr>
              </tr>
                     <tr height="20">
                       <td width="">Bundle Qty.</td>
                         <?
						  foreach($size_id_arr as $size_id=>$size_val)
							{
						 ?>
							   <td width="<? echo $td_width; ?>" align="center"  style="font-size:14px;">
							   <?  
							   $bdl_qty=floor($detali_data_arr[$dtls_id][$plice_id][$size_id]['marker_qty']/$plice_val['bundle_qty']); 
							    $extra_bdl=($detali_data_arr[$dtls_id][$plice_id][$size_id]['marker_qty']%$plice_val['bundle_qty']);
								if($extra_bdl!=0) $bdl_qty=$bdl_qty." Full & one $extra_bdl  pcs";
							  
							    echo $bdl_qty;
							    ?>	
                               </td>
							 
						 <?
							 }
						 ?>  
					  <td width="" align="center"></td>
                      <td width=""></td>
                      <td width="" align="center"></td>
                      <td width="" align="center"> </td>
                   </tr>       
                
              <?
				 $i=$i+1;
				 }
			  }
		
		     ?> 
    
         
      </table>
      <?
      $table_height=30+($i+1)*20;
	//echo $table_height;die;
	$div_position=$table_height+420;
	?>

       
       <div style=" width:160px; position:absolute; margin-top:20px;   ">
          <table border="1" cellpadding="1" cellspacing="1"   width="200" class="rpt_table" rules="all">
                  <tr  height="30">
                       <td width="100">Booking<br>Consumption <br>Per Dzn</td>
                       <td width="100" align="center" ></td>
                  </tr>
            </table>
       </div>
       
        <div style=" width:160px; position:absolute; left:220px; margin-top:20px;   ">
          <table border="1" cellpadding="1" cellspacing="1"   width="200"class="rpt_table" rules="all">
                  <tr  height="30" >
                       <td width="100" >CAD Marker<br>Consumption <br>Per Dzn</td>
                       <td width="100" align="center" ></td>
                  </tr>
            </table>
       </div>
         <div style=" width:180px; position:absolute; left:440px; margin-top:20px;   ">
          <table border="1" cellpadding="1" cellspacing="1"   width="180"class="rpt_table" rules="all">
                  <tr  height="30">
                       <td width="40" rowspan="2">Net<br>KGS <br>Used</td>
                       <td width="70" align="center" >KGs</td>
                       <td width="70" align="center" >G.Qty</td>
                  </tr>
                   <tr  height="30">
                       
                       <td width="70" align="center" ></td>
                       <td width="70" align="center" ></td>
                  </tr>
            </table>
       </div>
       
        <div style=" width:230px; position:absolute; right:191px; margin-top:20px;   ">
          <table border="1" cellpadding="1" cellspacing="1"   width="220"class="rpt_table" rules="all">
                  <tr  height="20">
                       <td width="80" rowspan="2">Net<br>Composition <br>Per Dzn</td>
                       <td width="70" align="center" >Net</td>
                       <td width="70" align="center" ></td>
                  </tr>
                   <tr  height="20">
                       
                       <td width="70" align="center" ></td>
                       <td width="70" align="center" ></td>
                  </tr>
            </table>
       </div>
         <div style=" width:180px; position:absolute; right:0; margin-top:20px;   ">
          <table border="1" cellpadding="1" cellspacing="1"   width="180"class="rpt_table" rules="all">
                  <tr  height="40">
                       <td width="100">Lay<br>Loss/Gain</td>
                       <td width="80" align="center" ></td>
                  </tr>
            </table>
       </div>
      <div style=" width:1100px; position:absolute; left:0px; margin-top:150px; ">
         <?
           echo signature_table(58, $company_id, "1100px");
         ?>
      </div>
 </div>
    <?
   exit();
}

if($action=="size_wise_repeat_cut_no")
{
	$size_wise_repeat_cut_no=return_field_value("gmt_num_rep_sty","variable_order_tracking","company_name='$data' and variable_list=28 and is_deleted=0 and status_active=1"); 
	if($size_wise_repeat_cut_no==1) $size_wise_repeat_cut_no=$size_wise_repeat_cut_no; else $size_wise_repeat_cut_no=0;
	
	echo "document.getElementById('size_wise_repeat_cut_no').value 			= '".$size_wise_repeat_cut_no."';\n";
	exit();	
}


?>