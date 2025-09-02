<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Grey Fabric Delivery Roll Wise
				
Functionality	:	
JS Functions	:
Created by		:	Fuad
Creation date 	: 	28-02-2015
Updated by 		: 		
Update date		: 		   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;

/*$sql_compact=sql_select("select a.barcode_no,b.production_qty from pro_roll_details a,pro_fab_subprocess_dtls b where   b.roll_id=a.id and b.is_deleted=0 and b.status_active=1 and a.is_deleted=0 and a.status_active=1 and b.entry_page=33");
	foreach($sql_compact as $c_id)
	{
		$compacting_arr[]=$c_id[csf('barcode_no')];
		$compacting_details_arr[$c_id[csf('barcode_no')]]['prod_qty']=$c_id[csf('production_qty')];		
	}
	print_r($compacting_details_arr);*/
//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Finish Fabric Production and QC By Roll","../", 1, 1, $unicode,'',''); 

if($db_type==0)
{
	$machine_array=return_library_array( "select id, concat(machine_no,'-',brand) as machine_name from lib_machine_name where category_id=4 and status_active=1 and is_deleted=0 and is_locked=0", "id", "machine_name");
}
else
{
	$machine_array=return_library_array( "select id, (machine_no || '-' || brand) as machine_name from lib_machine_name where category_id=4 and status_active=1 and is_deleted=0 and is_locked=0", "id", "machine_name");
}
?>	
<script>

	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';
	var scanned_barcode=new Array();
<? 
	$scanned_barcode_array=array(); $barcode_dtlsId_array=array(); $barcode_rollTableId_array=array(); $dtls_data_arr=array();
	$color_arr = return_library_array("select id, color_name from lib_color","id","color_name");
	$scanned_barcode_data=sql_select("select a.gsm, a.width, a.color_id,a.production_qty, a.receive_qnty, a.reject_qty, a.dia_width_type, a.machine_no_id, a.shift_name, a.rack_no, a.shelf_no, b.id, b.barcode_no, b.dtls_id from pro_finish_fabric_rcv_dtls a, pro_roll_details b where a.id=b.dtls_id and b.entry_form=66 and b.status_active=1 and b.is_deleted=0");
	foreach($scanned_barcode_data as $row)
	{
		$scanned_barcode_array[]=$row[csf('barcode_no')];
		$barcode_dtlsId_array[$row[csf('barcode_no')]]=$row[csf('dtls_id')];
		$barcode_rollTableId_array[$row[csf('barcode_no')]]=$row[csf('id')];
		$dtls_data_arr[$row[csf('barcode_no')]]=$row[csf('gsm')]."**".$row[csf('width')]."**".$color_arr[$row[csf('color_id')]]."**".$row[csf('receive_qnty')]."**".$row[csf('reject_qty')]."**".$row[csf('dia_width_type')]."**".$row[csf('machine_no_id')]."**".$row[csf('shift_name')]."**".$row[csf('rack_no')]."**".$row[csf('shelf_no')]."**".$row[csf('production_qty')];
	}
	
	$jsscanned_barcode_array= json_encode($scanned_barcode_array);
	echo "scanned_barcode = ". $jsscanned_barcode_array . ";\n";
	
	$jsbarcode_dtlsId_array= json_encode($barcode_dtlsId_array);
	echo "var barcode_dtlsId_array = ". $jsbarcode_dtlsId_array . ";\n";
	
	$jsbarcode_rollTableId_array= json_encode($barcode_rollTableId_array); 
	echo "var barcode_rollTableId_array = ". $jsbarcode_rollTableId_array . ";\n";
	
	$jsdtls_data_arr= json_encode($dtls_data_arr); 
	echo "var dtls_data_arr = ". $jsdtls_data_arr . ";\n";
	
	$po_details_array=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number");
	$jspo_details_array= json_encode($po_details_array);
	echo "var po_details_array = ". $jspo_details_array . ";\n";
	
	$composition_arr=array(); $constructtion_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	foreach( $data_array as $row )
	{
		$constructtion_arr[$row[csf('id')]]=$row[csf('construction')];
		$composition_arr[$row[csf('id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
	}
	
	$jsconstructtion_arr=json_encode($constructtion_arr);
	echo "var constructtion_arr = ". $jsconstructtion_arr . ";\n";
	
	$jscomposition_arr=json_encode($composition_arr);
	echo "var composition_arr = ". $jscomposition_arr . ";\n";
	
	$data_array=sql_select("SELECT a.company_id, b.prod_id, b.body_part_id, b.febric_description_id, b.gsm, b.width, c.barcode_no, c.id as roll_id, c.roll_no, c.po_breakdown_id, c.qnty FROM inv_receive_master a, pro_grey_prod_entry_dtls b, pro_roll_details c WHERE a.id=b.mst_id and b.id=c.dtls_id and a.receive_basis<>9 and a.entry_form in(2,22) and c.entry_form in(2,22) and c.status_active=1 and c.is_deleted=0");
	$roll_details_array=array(); $barcode_array=array(); 
	foreach($data_array as $row)
	{
		$roll_details_array[$row[csf("barcode_no")]]['company_id']=$row[csf("company_id")];
		$roll_details_array[$row[csf("barcode_no")]]['body_part']=$body_part[$row[csf("body_part_id")]];
		$roll_details_array[$row[csf("barcode_no")]]['body_part_id']=$row[csf("body_part_id")];
		$roll_details_array[$row[csf("barcode_no")]]['prod_id']=$row[csf("prod_id")];
		$roll_details_array[$row[csf("barcode_no")]]['deter_d']=$row[csf("febric_description_id")];
		$roll_details_array[$row[csf("barcode_no")]]['gsm']=$row[csf("gsm")];
		$roll_details_array[$row[csf("barcode_no")]]['width']=$row[csf("width")];
		$roll_details_array[$row[csf("barcode_no")]]['roll_id']=$row[csf("roll_id")];
		$roll_details_array[$row[csf("barcode_no")]]['roll_no']=$row[csf("roll_no")];
		$roll_details_array[$row[csf("barcode_no")]]['po_breakdown_id']=$row[csf("po_breakdown_id")];
		$roll_details_array[$row[csf("barcode_no")]]['qnty']=number_format($row[csf("qnty")],2,'.','');
		
		$barcode_array[$row[csf("barcode_no")]]=$row[csf("barcode_no")];
	}
	$jsroll_details_array= json_encode($roll_details_array);
	echo "var roll_details_array = ". $jsroll_details_array . ";\n";
	
	$jsbarcode_array= json_encode($barcode_array);
	echo "var barcode_array = ". $jsbarcode_array . ";\n";
	
	$batch_dtls_arr=array(); $batch_barcode_arr=array();
	$sql="SELECT a.id, a.entry_form, a.batch_no, a.color_id, b.barcode_no, b.width_dia_type FROM pro_batch_create_mst a, pro_batch_create_dtls b WHERE a.id=b.mst_id and a.entry_form in(0,66) and b.status_active=1 and b.is_deleted=0 and b.barcode_no>0";
	$result=sql_select($sql);
	foreach($result as $row)
	{
		$batch_dtls_arr[$row[csf("barcode_no")]]['batch_id']=$row[csf("id")];
		$batch_dtls_arr[$row[csf("barcode_no")]]['batch_no']=$row[csf("batch_no")];
		$batch_dtls_arr[$row[csf("barcode_no")]]['color_id']=$row[csf("color_id")];
		$batch_dtls_arr[$row[csf("barcode_no")]]['color']=$color_arr[$row[csf("color_id")]];
		$batch_dtls_arr[$row[csf("barcode_no")]]['entry_form']=$row[csf("entry_form")];
		$batch_dtls_arr[$row[csf("barcode_no")]]['width_dia_type']=$row[csf("width_dia_type")];
		$batch_barcode_arr[$row[csf("barcode_no")]]=$row[csf("barcode_no")];
	}
	
	$jsbatch_dtls_arr= json_encode($batch_dtls_arr);
	echo "var batch_dtls_arr = ". $jsbatch_dtls_arr . ";\n";
	
	$jsbatch_barcode_arr= json_encode($batch_barcode_arr);
	echo "var batch_barcode_arr = ". $jsbatch_barcode_arr . ";\n";
	
	$grey_iss_barcode_arr=return_library_array("select barcode_no from pro_roll_details where entry_form in(61,63) and status_active=1 and is_deleted=0","barcode_no","barcode_no");
	$jsgrey_iss_barcode_arr= json_encode($grey_iss_barcode_arr);
	echo "var grey_iss_barcode_arr = ". $jsgrey_iss_barcode_arr . ";\n";
	$compacting_arr=array();
	$compacting_details_arr=array();
	$sql_compact=sql_select("select a.barcode_no,b.production_qty from pro_roll_details a,pro_fab_subprocess_dtls b where   b.roll_id=a.id and b.is_deleted=0 and b.status_active=1 and a.is_deleted=0 and a.status_active=1 and b.entry_page=33");
	foreach($sql_compact as $c_id)
	{
		$compacting_arr[]=$c_id[csf('barcode_no')];
		$compacting_details_arr[$c_id[csf('barcode_no')]]['prod_qty']=$c_id[csf('production_qty')];		
	}
	$jscompacting_arr= json_encode($compacting_arr);
	echo "var compacting_arr= ". $jscompacting_arr . ";\n";
	$jscompacting_details_arr= json_encode($compacting_details_arr);
	echo "var compacting_details_arr= ". $jscompacting_details_arr . ";\n";
	
	$sql_delivery=sql_select("select barcode_no from  pro_roll_details where entry_form=67 and  status_active=1 and is_deleted=0");
	$roll_delivery_arr=array();
	foreach($sql_delivery as $inf)
	{
		$roll_delivery_arr[]=$inf[csf('barcode_no')];	
	}
	$roll_delivery_arr= json_encode($roll_delivery_arr);
	echo "var roll_delivery_arr = ". $roll_delivery_arr . ";\n";
?>
 // alert(compacting_arr)
	function openmypage_mrr()
	{ 
		var cbo_company_id = $('#cbo_company_id').val();
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/finish_fab_prod_roll_wise_entry_controller.php?cbo_company_id='+cbo_company_id+'&action=mrr_popup','Receive Popup', 'width=780px,height=350px,center=1,resize=1,scrolling=0','')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var recv_id=this.contentDoc.getElementById("hidden_system_id").value;	 //challan Id and Number
			
			if(recv_id!="")
			{
				fnc_reset_form();
				get_php_form_data(recv_id, "populate_data_from_data", "requires/finish_fab_prod_roll_wise_entry_controller");
					
				var barcode_nos=return_global_ajax_value( recv_id, 'barcode_nos', '', 'requires/finish_fab_prod_roll_wise_entry_controller');
				if(trim(barcode_nos)!="")
				{
					var barcode_upd=barcode_nos.split(",");
					for(var k=0; k<barcode_upd.length; k++)
					{
						create_row(1,barcode_upd[k]);
					}
				}
				set_button_status(1, permission, 'fnc_finish_fab_production_roll_wise',1);
			}
		}
	}
	
	function openmypage_barcode()
	{ 
		var company_id=$('#cbo_company_id').val();
		var service_source=$('#cbo_service_source').val();
		
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/finish_fab_prod_roll_wise_entry_controller.php?company_id='+company_id+'&action=barcode_popup'+'&service_source='+service_source,'Barcode Popup', 'width=780px,height=350px,center=1,resize=1,scrolling=0','')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var barcode_nos=this.contentDoc.getElementById("hidden_barcode_nos").value; //Barcode Nos
			var hide_service_source=this.contentDoc.getElementById("service_source").value; //Barcode Nos
			
			if(hide_service_source!=service_source)
			{
				$('#cbo_service_source').val(hide_service_source);
				load_drop_down('requires/finish_fab_prod_roll_wise_entry_controller',hide_service_source+'**'+company_id,'load_drop_down_knitting_com','dyeing_company_td' );
			}
			
			if(barcode_nos!="")
			{
				var barcode_upd=barcode_nos.split(",");
				for(var k=0; k<barcode_upd.length; k++)
				{
					create_row(0,barcode_upd[k]);
				}
				set_all_onclick();
			}
		}
	}
	
	function generate_report_file(data,action)
	{
		window.open("requires/finish_fab_prod_roll_wise_entry_controller.php?data=" + data+'&action='+action, true );
	}

	function fnc_finish_fab_production_roll_wise( operation )
	{
		if(operation==2)
		{
			show_msg('13');
			return;
		}
		
		if(operation==4)
		{
			var report_title=$( "div.form_caption" ).html();
			generate_report_file( $('#cbo_company_id').val()+'*'+$('#txt_challan_no').val()+'*'+$('#update_id').val()+'*'+report_title,'grey_delivery_print');
			return;
		}
		
	 	if(form_validation('cbo_company_id*cbo_service_source*cbo_service_company*txt_recv_date','Company*Service Source*Service Company*Receive Date')==false)
		{
			return; 
		}
		var j=0; var dataString=''; var prev_batch=''; var prev_color=''; var breakOut = true; var new_batch_no=''; var new_batch_id='';
		$("#scanning_tbl").find('tbody tr').each(function()
		{
			if(breakOut==false)
			{
				return;	
			}
			var barcodeNo=$(this).find('input[name="barcodeNo[]"]').val();
			var rollNo=$(this).find("td:eq(2)").text();
			var batchNo=$(this).find('input[name="batchNo[]"]').val();
			var bodyPartId=$(this).find('input[name="bodyPartId[]"]').val();
			var consComp=$(this).find("td:eq(6)").text();
			var gsm=$(this).find('input[name="gsm[]"]').val();
			var dia=$(this).find('input[name="dia[]"]').val();
			var color=$(this).find('input[name="color[]"]').val();
			var diaType=$(this).find('select[name="diaType[]"]').val();
			var reJectQty=$(this).find('input[name="reJectQty[]"]').val();
			var qcPassQty=$(this).find("td:eq(13)").text();
			var cboMachine=$(this).find('select[name="cboMachine[]"]').val();
			var cboShift=$(this).find('select[name="cboShift[]"]').val();
			var rack=$(this).find('input[name="rack[]"]').val();
			var shelf=$(this).find('input[name="shelf[]"]').val();
			
			var batchId=$(this).find('input[name="batchId[]"]').val();
			var deterId=$(this).find('input[name="deterId[]"]').val();
			var orderId=$(this).find('input[name="orderId[]"]').val();
			var rollWgt=$(this).find('input[name="prodQty[]"]').val();
			var rollId=$(this).find('input[name="rollId[]"]').val();
			var dtlsId=$(this).find('input[name="dtlsId[]"]').val();
			var rolltableId=$(this).find('input[name="rolltableId[]"]').val();
			
			try 
			{
				if(batchNo=="")
				{
					alert("Please Insert Batch No.");
					breakOut = false;
					return false;
				}
				
				if(color=="")
				{
					alert("Please Insert Color.");
					breakOut = false;
					return false;
				}
				
				var action_dis=$(this).find('input[name="batchNo[]"]').is(':disabled');
				if(batchId=="" || action_dis==false)
				{
					if(prev_batch=="")
					{
						prev_color=color;
						prev_batch=batchNo;
					}
					else
					{
						if(prev_batch!=batchNo)
						{
							alert("Please Insert Same Batch No.");	
							$(this).find('input[name="batchNo[]"]').focus();
							breakOut = false;
							return false;
						}
						
						if(prev_color!=color)
						{
							alert("Please Insert Same Color.");	
							$(this).find('input[name="color[]"]').focus();
							breakOut = false;
							return false;
						}
					}
					
					new_batch_no=batchNo; 
					if(new_batch_id=='') new_batch_id=batchId; 
				}
				
				j++;
				
				dataString+='&barcodeNo_' + j + '=' + barcodeNo + '&rollNo_' + j + '=' + rollNo + '&batchNo_' + j + '=' + batchNo + '&bodyPartId_' + j + '=' + bodyPartId + '&consComp_' + j + '=' + consComp + '&gsm_' + j + '=' + gsm + '&dia_' + j + '=' + dia + '&color_' + j + '=' + color + '&diaType_' + j + '=' + diaType + '&reJectQty_' + j + '=' + reJectQty + '&qcPassQty_' + j + '=' + qcPassQty + '&cboMachine_' + j + '=' + cboMachine + '&cboShift_' + j + '=' + cboShift + '&rack_' + j + '=' + rack + '&shelf_' + j + '=' + shelf + '&batchId_' + j + '=' + batchId + '&deterId_' + j + '=' + deterId + '&orderId_' + j + '=' + orderId + '&rollWgt_' + j + '=' + rollWgt + '&rollId_' + j + '=' + rollId + '&dtlsId_' + j + '=' + dtlsId + '&rolltableId_' + j + '=' + rolltableId;
			}
			catch(e) 
			{
				//got error no operation
			}
		});
		
		if(breakOut==false)
		{
			return;	
		}
		
		if(j<1)
		{
			alert('No data');
			return;
		}

		//alert(dataString);return;
		var data="action=save_update_delete&operation="+operation+'&tot_row='+j+'&new_batch_no='+new_batch_no+'&new_batch_id='+new_batch_id+get_submitted_data_string('txt_recv_no*cbo_company_id*cbo_service_source*cbo_service_company*txt_recv_date*txt_recv_challan*cbo_store_name*fabric_store_auto_update*update_id*txt_deleted_id',"../")+dataString;
		//alert(data);return;
		freeze_window(operation);
		
		http.open("POST","requires/finish_fab_prod_roll_wise_entry_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange =fnc_finish_fab_production_roll_wise_Reply_info;
	}

	function fnc_finish_fab_production_roll_wise_Reply_info()
	{
		if(http.readyState == 4) 
		{
			//release_freezing();return;
			var response=trim(http.responseText).split('**');
			show_msg(response[0]);
			
			if((response[0]==0 || response[0]==1))
			{
				document.getElementById('update_id').value = response[1];
				document.getElementById('txt_recv_no').value = response[2];
				$('#txt_deleted_id').val( '' );
				add_dtls_data( response[3]);
				set_button_status(1, permission, 'fnc_finish_fab_production_roll_wise',1);
			}
			else if(response[0]==11)
			{
				alert("Duplicate Batch No");
			}
			release_freezing();
		}
	}
	
	function create_row(is_update,barcode_no)
	{
		var row_num=$('#txt_tot_row').val();
		var bar_code=trim(barcode_no);
		var num_row =$('#scanning_tbl tbody tr').length; 
		
		var cbo_company_id = $('#cbo_company_id').val();
		var cbo_service_source = $('#cbo_service_source').val();
		if (form_validation('cbo_company_id*cbo_service_source','Company*Service Source')==false)
		{
			return;
		}
		
		var gsm=''; var width=''; var color=''; var receive_qnty=''; var reject_qty=''; var dia_width_type=''; var machine=''; var shift_name=''; var rack=''; var shelf=''; var production_qty='';
		if(is_update==0)
		{
			var check_barcode=batch_barcode_arr[bar_code]; 
			if(cbo_service_source==3 && !(check_barcode))  
			{
				check_barcode=grey_iss_barcode_arr[bar_code];
			}

			if(!check_barcode)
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
			
			receive_qnty=roll_details_array[bar_code]['qnty'];
			gsm=roll_details_array[bar_code]['gsm'];
			width=roll_details_array[bar_code]['width'];
			if( jQuery.inArray( barcode_array[bar_code], compacting_arr )>-1) 
			{
				production_qty=compacting_details_arr[bar_code]['prod_qty'];
			}
			else
			{
				production_qty=roll_details_array[bar_code]['qnty'];
			}
		}
		else
		{
			var dtls_data=dtls_data_arr[bar_code].split("**");
			gsm=dtls_data[0]; 
			width=dtls_data[1]; 
			color=dtls_data[2]; 
			receive_qnty=dtls_data[3]; 
			reject_qty=dtls_data[4]; 
			dia_width_type=dtls_data[5]; 
			machine=dtls_data[6]; 
			shift_name=dtls_data[7]; 
			rack=dtls_data[8]; 
			shelf=dtls_data[9]; 
			production_qty=dtls_data[10];
		}
		
		var company_id=roll_details_array[bar_code]['company_id'];
		if(cbo_company_id!=company_id)
		{
			alert("Multiple Company Not Allowed");
			return;	
		}
			
		var bar_code_no=$('#barcodeNo_'+row_num).val();
		if(bar_code_no!="")
		{
			row_num++;
			$("#scanning_tbl tbody tr:first").clone().find("td,input,select").each(function()
			{
				$(this).attr({ 
				  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ row_num },
				  'value': function(_, value) { return value }              
				});
			}).end().prependTo("#scanning_tbl");
			
			$("#scanning_tbl tbody tr:first").removeAttr('id').attr('id','tr_'+row_num);
		}
		
		var cons_comp=constructtion_arr[roll_details_array[bar_code]['deter_d']]+", "+composition_arr[roll_details_array[bar_code]['deter_d']];
		if(!batch_barcode_arr[bar_code])
		{ 
			$("#batchNo_"+row_num).val('');
			$("#color_"+row_num).val('');
			$("#batchId_"+row_num).val('');
			$("#diaType_"+row_num).val(0);
			
			$('#batchNo_'+row_num).removeAttr('disabled','disabled');
			$('#color_'+row_num).removeAttr('disabled','disabled');
		}
		else
		{
			$("#batchNo_"+row_num).val(batch_dtls_arr[bar_code]['batch_no']);
			$("#color_"+row_num).val(batch_dtls_arr[bar_code]['color']);
			$("#batchId_"+row_num).val(batch_dtls_arr[bar_code]['batch_id']);	
			$("#diaType_"+row_num).val(batch_dtls_arr[bar_code]['width_dia_type']);
			
			if(batch_dtls_arr[bar_code]['entry_form']==0)
			{
				$('#batchNo_'+row_num).attr('disabled','disabled');
				$('#color_'+row_num).attr('disabled','disabled');
			}
			else
			{
				$('#batchNo_'+row_num).removeAttr('disabled','disabled');
				$('#color_'+row_num).removeAttr('disabled','disabled');
			}
		}
		
		$("#sl_"+row_num).text(row_num);
		$("#barcode_"+row_num).text(barcode_array[bar_code]);
		$("#roll_"+row_num).text(roll_details_array[bar_code]['roll_no']);
		$("#orderNo_"+row_num).text(po_details_array[roll_details_array[bar_code]['po_breakdown_id']]);
		$("#bodyPart_"+row_num).text(roll_details_array[bar_code]['body_part']);
		$("#cons_"+row_num).text(cons_comp);
		$("#gsm_"+row_num).val(gsm);
		$("#dia_"+row_num).val(width);
		//$("#rollWeight_"+row_num).text(roll_details_array[bar_code]['qnty']);
		
		$("#reJectQty_"+row_num).val(reject_qty);
		$("#qcPassQty_"+row_num).text(receive_qnty);
		$("#cboMachine_"+row_num).val(machine);
		$("#cboShift_"+row_num).val(shift_name);
		$("#rack_"+row_num).val(rack);
		$("#shelf_"+row_num).val(shelf);
		
		$("#barcodeNo_"+row_num).val(barcode_array[bar_code]);
		$("#deterId_"+row_num).val(roll_details_array[bar_code]['deter_d']);
		$("#bodyPartId_"+row_num).val(roll_details_array[bar_code]['body_part_id']);
		$("#orderId_"+row_num).val(roll_details_array[bar_code]['po_breakdown_id']);
		$("#rollId_"+row_num).val(roll_details_array[bar_code]['roll_id']);
		$("#dtlsId_"+row_num).val(barcode_dtlsId_array[bar_code]);
		$("#rolltableId_"+row_num).val(barcode_rollTableId_array[bar_code]);
		
		if( jQuery.inArray( barcode_array[bar_code], compacting_arr )>-1) 
		{
			$("#prodQty_"+row_num).val(production_qty);
			$("#prodQty_"+row_num).attr('disabled','true');
		}
		else
		{
			$("#prodQty_"+row_num).val(production_qty);
			$('#prodQty_'+row_num).removeAttr('disabled','disabled');
		}
		$('#prodQty_'+row_num).removeAttr("onKeyUp").attr("onKeyUp","balance_qty("+row_num+");");
		$('#reJectQty_'+row_num).removeAttr("onKeyUp").attr("onKeyUp","balance_qty("+row_num+");");
		$('#cboMachine_'+row_num).removeAttr("onchange").attr("onchange","copy_value(this.value,'cboMachine_',"+row_num+");");
		$('#rack_'+row_num).removeAttr("onBlur").attr("onBlur","copy_value(this.value,'rack_',"+row_num+");");
		$('#shelf_'+row_num).removeAttr("onBlur").attr("onBlur","copy_value(this.value,'shelf_',"+row_num+");");
		
		$('#decrease_'+row_num).removeAttr("onclick").attr("onclick","fn_deleteRow("+row_num+");");
		
		if(is_update!=0)
		{
			if( jQuery.inArray( barcode_array[bar_code], roll_delivery_arr)>-1) 
			{ 
				$("#batchNo_"+row_num).attr('disabled','true');
				$("#gsm_"+row_num).attr('disabled','true');
				$("#dia_"+row_num).attr('disabled','true');
				$("#color_"+row_num).attr('disabled','true');
				$("#diaType_"+row_num).attr('disabled','true');
				$("#prodQty_"+row_num).attr('disabled','true');
				$("#reJectQty_"+row_num).attr('disabled','true');
				$("#cboMachine_"+row_num).attr('disabled','true');
				$("#cboShift_"+row_num).attr('disabled','true');
				$("#rack_"+row_num).attr('disabled','true');
				$("#shelf_"+row_num).attr('disabled','true');
			}
		}
		
		scanned_barcode.push(bar_code);
		$('#txt_tot_row').val(row_num);
		$('#txt_bar_code_num').val('');
		$('#txt_bar_code_num').focus();
	}
	
	$('#txt_bar_code_num').live('keydown', function(e) {
		if (e.keyCode === 13) 
		{
			e.preventDefault();
			var bar_code=$('#txt_bar_code_num').val();
			create_row(0,bar_code);
			set_all_onclick();
		}
	});
	
	function add_dtls_data( data )
	{
		var barcode_datas=data.split(",");
		for(var k=0; k<barcode_datas.length; k++)
		{
			var datas=barcode_datas[k].split("__");
			var barcode_no=datas[0];
			var dtls_id=datas[1];
			var roll_table_id=datas[2];
			
			barcode_dtlsId_array[barcode_no] = dtls_id;
			barcode_rollTableId_array[barcode_no] = roll_table_id;
		}
		
		$("#scanning_tbl").find('tbody tr').each(function()
		{
			var barcodeNo=$(this).find('input[name="barcodeNo[]"]').val();
			var dtlsId=$(this).find('input[name="dtlsId[]"]').val();
			
			if(dtlsId=="") 
			{
				$(this).find('input[name="dtlsId[]"]').val(barcode_dtlsId_array[barcodeNo]);	
				$(this).find('input[name="rolltableId[]"]').val(barcode_rollTableId_array[barcodeNo]);	
			}
		});
	}
	
	function fn_deleteRow( rid )
	{
		var num_row =$('#scanning_tbl tbody tr').length;
		var bar_code =$("#barcodeNo_"+rid).val();
		if( jQuery.inArray( bar_code, roll_delivery_arr)>-1) 
		{ 
			alert('Sorry! Barcode Already Delivery to Store.'); 
			return; 
		}
		
		var dtlsId =$("#dtlsId_"+rid).val();
		var txt_deleted_id=$('#txt_deleted_id').val();
		
		if(num_row==1)
		{
			$("#tr_"+rid).remove();
			var html='<tr id="tr_1" align="center" valign="middle"><td width="30" id="sl_1"></td><td width="70" id="barcode_1"></td><td width="50" id="roll_1"></td><td style="word-break:break-all;" width="80" id="orderNo_1"></td><td width="80" id="batch_1"><input type="text" name="batchNo[]" id="batchNo_1" style="width:67px" class="text_boxes" disabled/></td><td style="word-break:break-all;" width="70" id="bodyPart_1"></td><td style="word-break:break-all;" width="120" id="cons_1" align="left"></td><td width="60" id="gsmTd_1"><input type="text" name="gsm[]" id="gsm_1" style="width:47px" class="text_boxes_numeric"/></td><td width="60" id="diawidth_1"><input type="text" name="dia[]" id="dia_1" style="width:47px" class="text_boxes"/></td><td width="70" id="colorName_1"><input type="text" name="color[]" id="color_1" style="width:57px" class="text_boxes" disabled/></td><td width="75" id="type_1">'+'<? echo create_drop_down( "diaType_1",73,$fabric_typee,"",1,"- Select -",0,'copy_value(this.value,"cboMachine_",1);',0,'','','','','','','diaType[]'); ?>'+'</td><td width="65" align="right" id="rollWeight_1"><input type="text" name="prodQty[]" id="prodQty_1" style="width:55px" class="text_boxes_numeric" onKeyUp="balance_qty(1)"/></td><td width="70" id="reject_1"><input type="text" name="reJectQty[]" id="reJectQty_1" style="width:58px" class="text_boxes_numeric" onKeyUp="balance_qty(1)"/></td><td width="60" align="right" id="qcPassQty_1"></td><td width="75" id="machine_1">'+'<? echo create_drop_down( "cboMachine_1",73,$machine_array,"",1,"- Select -",0,"",0,'','','','','','',"cboMachine[]"); ?>'+'</td><td width="75" id="shift_1">'+'<? echo create_drop_down( "cboShift_1",73,$shift_name,"", 1, "- Select -",0,'',0,'','','','','','','cboShift[]'); ?>'+'</td><td width="65" id="rk_1"><input type="text" name="rack[]" id="rack_1" onBlur="copy_value(this.value,'+"'rack_'"+',1)" style="width:50px" class="text_boxes"/></td><td width="65" align="center" id="slf_1"><input type="text" name="shelf[]" id="shelf_1" onBlur="copy_value(this.value,'+"'shelf_'"+',1)" style="width:50px" class="text_boxes_numeric"/></td><td id="button_1" align="center"><input type="button" id="decrease_1" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(1);" /><input type="hidden" name="barcodeNo[]" id="barcodeNo_1"/><input type="hidden" name="batchId[]" id="batchId_1"/><input type="hidden" name="deterId[]" id="deterId_1"/><input type="hidden" name="bodyPartId[]" id="bodyPartId_1"/><input type="hidden" name="orderId[]" id="orderId_1"/><input type="hidden" name="rollId[]" id="rollId_1"/><input type="hidden" name="rollWgt[]" id="rollWgt_1"/><input type="hidden" name="dtlsId[]" id="dtlsId_1"/><input type="hidden" name="rolltableId[]" id="rolltableId_1"/></td></tr>';
			$("#scanning_tbl tbody").html(html);	
		}
		else
		{
			$("#tr_"+rid).remove();
		}
		
		var selected_id='';
		if(dtlsId!='')
		{
			if(selected_id=='') selected_id=dtlsId; else selected_id=txt_deleted_id+','+dtlsId;
			$('#txt_deleted_id').val( selected_id );
		}
		
		var index = scanned_barcode.indexOf(bar_code);
		scanned_barcode.splice(index,1);
	}
	
	function balance_qty( rid )
	{
		var roll_qty=$("#prodQty_"+rid).val()*1;
		var reject_qty=$("#reJectQty_"+rid).val()*1;
		if(reject_qty>roll_qty)
		{
			alert("Reject Quantity Exceeds Roll Wgt.");
			$("#reJectQty_"+rid).val('');
			reject_qty=0;
		}
		var qcPassQty=roll_qty-reject_qty;
		$("#qcPassQty_"+rid).text(qcPassQty.toFixed(2));
	}
	
	function fnc_reset_form()
	{
		$('#scanning_tbl tbody tr').remove();
		
		var html='<tr id="tr_1" align="center" valign="middle"><td width="30" id="sl_1"></td><td width="70" id="barcode_1"></td><td width="50" id="roll_1"></td><td style="word-break:break-all;" width="80" id="orderNo_1"></td><td width="80" id="batch_1"><input type="text" name="batchNo[]" id="batchNo_1" style="width:67px" class="text_boxes" disabled/></td><td style="word-break:break-all;" width="70" id="bodyPart_1"></td><td style="word-break:break-all;" width="120" id="cons_1" align="left"></td><td width="60" id="gsmTd_1"><input type="text" name="gsm[]" id="gsm_1" style="width:47px" class="text_boxes_numeric"/></td><td width="60" id="diawidth_1"><input type="text" name="dia[]" id="dia_1" style="width:47px" class="text_boxes"/></td><td width="70" id="colorName_1"><input type="text" name="color[]" id="color_1" style="width:57px" class="text_boxes" disabled/></td><td width="75" id="type_1">'+'<? echo create_drop_down( "diaType_1",73,$fabric_typee,"",1,"- Select -",0,'',0,'','','','','','','diaType[]'); ?>'+'</td><td width="65" align="right" id="rollWeight_1"><input type="text" name="prodQty[]" id="prodQty_1" style="width:55px" class="text_boxes_numeric" onKeyUp="balance_qty(1)"/></td><td width="70" id="reject_1"><input type="text" name="reJectQty[]" id="reJectQty_1" style="width:58px" class="text_boxes_numeric" onKeyUp="balance_qty(1)"/></td><td width="60" align="right" id="qcPassQty_1"></td><td width="75" id="machine_1">'+'<? echo create_drop_down( "cboMachine_1",73,$machine_array,"",1,"- Select -",0,'copy_value(this.value,"cboMachine_",1);',0,'','','','','','','cboMachine[]'); ?>'+'</td><td width="75" id="shift_1">'+'<? echo create_drop_down( "cboShift_1",73,$shift_name,"", 1, "- Select -",0,'',0,'','','','','','','cboShift[]'); ?>'+'</td><td width="65" id="rk_1"><input type="text" name="rack[]" id="rack_1" onBlur="copy_value(this.value,'+"'rack_'"+',1)" style="width:50px" class="text_boxes"/></td><td width="65" align="center" id="slf_1"><input type="text" name="shelf[]" id="shelf_1" onBlur="copy_value(this.value,'+"'shelf_'"+',1)" style="width:50px" class="text_boxes_numeric"/></td><td id="button_1" align="center"><input type="button" id="decrease_1" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(1);" /><input type="hidden" name="barcodeNo[]" id="barcodeNo_1"/><input type="hidden" name="batchId[]" id="batchId_1"/><input type="hidden" name="deterId[]" id="deterId_1"/><input type="hidden" name="bodyPartId[]" id="bodyPartId_1"/><input type="hidden" name="orderId[]" id="orderId_1"/><input type="hidden" name="rollId[]" id="rollId_1"/><input type="hidden" name="rollWgt[]" id="rollWgt_1"/><input type="hidden" name="dtlsId[]" id="dtlsId_1"/><input type="hidden" name="rolltableId[]" id="rolltableId_1"/></td></tr>';
		
		$('#txt_recv_no').val('');
		$('#cbo_company_id').val(0);
		$('#cbo_company_id').removeAttr('disabled','disabled');
		$('#cbo_service_source').val(0);
		$('#cbo_service_source').removeAttr('disabled','disabled');
		$('#cbo_service_company').val('');
		$('#cbo_store_name').val(0);
		$('#txt_recv_challan').val('');
		$('#txt_recv_date').val('');
		$('#txt_deleted_id').val('');
		$('#txt_tot_row').val(1);
		$('#update_id').val('');
		$("#scanning_tbl tbody").html(html);
		set_button_status(0, permission, 'fnc_finish_fab_production_roll_wise',1);	
	}

	function copy_value(value,field_id,i) 
	{
		var rowCount=$('#scanning_tbl tbody tr').length;
		for(var j=i; j>=1; j--)
		{
			document.getElementById(field_id+j).value=value;
		}
	}
	
</script>
</head>
<body onLoad="set_hotkey();">
    <div align="center" style="width:100%;">
		<? echo load_freeze_divs ("../../",$permission); ?>
        <form name="rollscanning_1" id="rollscanning_1"  autocomplete="off"  >
            <fieldset style="width:810px;">
				<legend>Roll Scanning</legend>
                <table cellpadding="0" cellspacing="2" width="800">
                    <tr>
                        <td colspan="6" align="center"><b>Receive No&nbsp;</b>
                        	<input type="text" name="txt_recv_no" id="txt_recv_no" class="text_boxes" style="width:140px;" onDblClick="openmypage_mrr()" placeholder="Double Click To Search" readonly/>
                            <input type="hidden" name="update_id" id="update_id"/>
                        </td>
                    </tr>
                    <tr>
                        <td align="right" class="must_entry_caption">Company</td>
                        <td>
                            <? 
                                echo create_drop_down( "cbo_company_id", 152, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by company_name","id,company_name", 1, "-- Select --", 0, "load_drop_down( 'requires/finish_fab_prod_roll_wise_entry_controller', this.value, 'load_drop_down_store', 'store_td' );get_php_form_data(this.value,'fabric_store_auto_update','requires/finish_fab_prod_roll_wise_entry_controller' );",0 );
                            ?>
                        </td>
                        <td class="must_entry_caption" align="right">Service Source</td>
                        <td>
							<?
                                echo create_drop_down( "cbo_service_source", 152, $knitting_source, "", 1, "-- Select --", $selected, "load_drop_down( 'requires/finish_fab_prod_roll_wise_entry_controller',this.value+'**'+$('#cbo_company_id').val(),'load_drop_down_knitting_com','dyeing_company_td' );","","1,3" );
                            ?>
                        </td>
                        <td align="right" class="must_entry_caption">Service Company</td>
                        <td id="dyeing_company_td">
                            <?
                                echo create_drop_down( "cbo_service_company", 152, $blank_array,"", 1, "-- Select --", $selected, "","","" );
                            ?>
                        </td>
                    </tr>
                    <tr>
                    	<td align="right" class="must_entry_caption" width="100">Receive Date</td>
                        <td><input type="text" name="txt_recv_date" id="txt_recv_date" class="datepicker" style="width:140px;" readonly /></td>
                        <td align="right">Receive Challan</td>
                        <td>
                        	<input type="text" name="txt_recv_challan" id="txt_recv_challan" class="text_boxes_numeric" style="width:140px;"/>
                        </td>
                        <td align="right"> Store Name </td>
                        <td id="store_td">
                            <?
                                echo create_drop_down( "cbo_store_name", 152, $blank_array,"",1, "--Select --", 1, "" );
                            ?>
                        </td>
                    </tr>
                    <tr>
                    	<td height="5" colspan="6"></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="6"><strong>Roll Number</strong>&nbsp;&nbsp;
                            <input type="text" name="txt_bar_code_num" id="txt_bar_code_num" class="text_boxes_numeric" style="width:170px;" onDblClick="openmypage_barcode()" placeholder="Browse/Write/scan"/>
                        </td>
                    </tr>
                </table>
			</fieldset>
			<br>
			<fieldset style="width:1220px;text-align:left">
				<style>
                    #scanning_tbl tr td
                    {
                        background-color:#FFF;
                        color:#000;
                        border: 1px solid #666666;
                        line-height:12px;

                        height:20px;
                        overflow:auto;
                    }
                </style>
				<table cellpadding="0" width="1300" cellspacing="0" border="1" id="scanning_tbl_top" class="rpt_table" rules="all">
                    <thead>
                    	<th width="30">SL</th>
                        <th width="70">Barcode No</th>
                        <th width="50">Roll No</th>
                        <th width="80">Order No</th>
                        <th width="80" class="must_entry_caption">Batch No</th>
                        <th width="70">Body Part</th>
                        <th width="120">Construction/ Composition</th>
                        <th width="60">GSM</th>
                        <th width="60">Dia</th>
                        <th width="70">Color</th>
                        <th width="75">Dia/Width Type</th>
                        <th width="67">Prod. Qty.</th>
                        <th width="70">Reject Qty.</th>
                        <th width="60">QC Pass Qty.</th>
                        <th width="75">Machine Name</th>
                        <th width="75">Shift Name</th>
                        <th width="65">Rack</th>
                        <th width="65">Shelf</th>
                        <th></th>
                    </thead>
                 </table>
                 <div style="width:1320px; max-height:250px; overflow-y:scroll" align="left">
                 	<table cellpadding="0" cellspacing="0" width="1300" border="1" id="scanning_tbl" rules="all" class="rpt_table">
                    	<tbody>
                        	<tr id="tr_1" align="center" valign="middle">
                                <td width="30" id="sl_1"></td>
                                <td width="70" id="barcode_1"></td>
                                <td width="50" id="roll_1"></td>
                                <td style="word-break:break-all;" width="80" id="orderNo_1"></td>
                                <td width="80" id="batch_1"><input type="text" name="batchNo[]" id="batchNo_1" style="width:67px" class="text_boxes" disabled/></td>
                                <td style="word-break:break-all;" width="70" id="bodyPart_1"></td>
                                <td style="word-break:break-all;" width="120" id="cons_1" align="left"></td>
                                <td width="60" id="gsmTd_1"><input type="text" name="gsm[]" id="gsm_1" style="width:47px" class="text_boxes_numeric"/></td>
                                <td width="60" id="diawidth_1"><input type="text" name="dia[]" id="dia_1" style="width:47px" class="text_boxes"/></td>
                                <td width="70" id="colorName_1"><input type="text" name="color[]" id="color_1" style="width:57px" class="text_boxes" disabled/></td>
                                <td width="75" id="type_1"><? echo create_drop_down( "diaType_1",73,$fabric_typee,"",1,"- Select -",0,'',0,'','','','','','','diaType[]'); ?></td>
                                <td width="67" align="right" id="rollWeight_1"><input type="text" name="prodQty[]" id="prodQty_1" style="width:55px" class="text_boxes_numeric"  onKeyUp="balance_qty(1)"/></td>
                                <td width="70" id="reject_1"><input type="text" name="reJectQty[]" id="reJectQty_1" style="width:58px" class="text_boxes_numeric" onKeyUp="balance_qty(1)"/></td>
                                <td width="60" align="right" id="qcPassQty_1"></td>
                                <td width="75" id="machine_1"><? echo create_drop_down("cboMachine_1",73,$machine_array,"",1,"- Select -",0,"copy_value(this.value,'cboMachine_',1);",0,'','','','','','','cboMachine[]'); ?></td>
                                <td width="75" id="shift_1"><? echo create_drop_down( "cboShift_1",73,$shift_name,"", 1, "- Select -",0,'',0,'','','','','','','cboShift[]'); ?></td>
                                <td width="65" id="rk_1"><input type="text" name="rack[]" id="rack_1" style="width:50px" class="text_boxes" onBlur="copy_value(this.value,'shelf_',1)"/></td>
                                <td width="65" id="slf_1" align="center"><input type="text" name="shelf[]" id="shelf_1" style="width:50px" class="text_boxes_numeric" onBlur="copy_value(this.value,'shelf_',1)"/></td>
                                <td id="button_1" align="center">
                                    <input type="button" id="decrease_1" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(1);" />
                                    <input type="hidden" name="barcodeNo[]" id="barcodeNo_1"/>
                                    <input type="hidden" name="batchId[]" id="batchId_1"/>
                                    <input type="hidden" name="deterId[]" id="deterId_1"/>
                                    <input type="hidden" name="bodyPartId[]" id="bodyPartId_1"/>
                                    <input type="hidden" name="orderId[]" id="orderId_1"/>
                                    <input type="hidden" name="rollId[]" id="rollId_1"/>
                                    <input type="hidden" name="rollWgt[]" id="rollWgt_1"/>
                                    <input type="hidden" name="dtlsId[]" id="dtlsId_1"/>
                                    <input type="hidden" name="rolltableId[]" id="rolltableId_1"/>
                                </td>
                            </tr>
                        </tbody>
                	</table>
                </div>
                <br>
                <table width="1300" cellpadding="0" cellspacing="0" border="1" id="" rules="all">
                    <tr>
                        <td align="center" class="button_container">
                        	<input type="hidden" name="txt_tot_row" id="txt_tot_row" class="text_boxes" value="1">
                            <input type="hidden" name="txt_deleted_id" id="txt_deleted_id" class="text_boxes" value="">
                            <input type="hidden" name="fabric_store_auto_update" id="fabric_store_auto_update" readonly>
                            <? 
                            	echo load_submit_buttons($permission,"fnc_finish_fab_production_roll_wise",0,0,"fnc_reset_form()",1);
                            ?>
                        </td>
                    </tr>  
                </table>
			</fieldset>
        </form>	 
    </div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
