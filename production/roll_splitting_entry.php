<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Grey Fabric Delivery Roll Wise
				
Functionality	:	
JS Functions	:
Created by		:	Ashrafl
Creation date 	: 	28-04-2015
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

//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Finish Fabric Production and QC By Roll","../", 1, 1, $unicode,'',''); 



?>	
<script>

	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';
	var scanned_barcode=new Array();
<? 
	$scanned_barcode_array=array(); $barcode_dtlsId_array=array(); $barcode_rollTableId_array=array(); $dtls_data_arr=array();
	$color_arr = return_library_array("select id, color_name from lib_color","id","color_name");
	$company_arr = return_library_array("select id, company_name from lib_company","id","company_name");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$buyer_name_array=return_library_array( "select id, short_name from lib_buyer", "id", "short_name");
	$yean_count_arr=return_library_array( "select id,yarn_count from lib_yarn_count where is_deleted=0 and status_active=1 order by yarn_count", "id", "yarn_count");
	$scanned_barcode_data=sql_select("select barcode_no from pro_roll_split where  status_active=1 and is_deleted=0");
	foreach($scanned_barcode_data as $row)
	{
		$scanned_barcode_array[]=$row[csf('barcode_no')];
	
	}
	$jsscanned_barcode_array= json_encode($scanned_barcode_array);
	echo "scanned_barcode = ". $jsscanned_barcode_array . ";\n";
	
	$barcodeData=sql_select( "select barcode_no from pro_roll_details where  entry_form=64 and status_active=1 and is_deleted=0");
	foreach ($barcodeData as $row)
	{
		$batch_crated_arr[]=$row[csf('barcode_no')];
	}
	$jsbatch_crated_arr= json_encode($batch_crated_arr);
	echo "batch_crated_arr = ". $jsbatch_crated_arr . ";\n";
	
	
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
	
	$data_array=sql_select("SELECT a.id,a.entry_form,b.id as grey_id, a.company_id,a.knitting_company,a.knitting_source, b.prod_id, b.body_part_id, b.febric_description_id, b.yarn_lot, b.yarn_count, c.barcode_no, c.id as roll_id, c.roll_no, c.po_breakdown_id, c.qnty FROM inv_receive_master a, pro_grey_prod_entry_dtls b, pro_roll_details c WHERE a.id=b.mst_id and b.id=c.dtls_id and a.receive_basis<>9 and a.entry_form in(2,22) and c.entry_form in(2,22) and c.status_active=1 and c.is_deleted=0");
	$roll_details_array=array(); $barcode_array=array(); 
	foreach($data_array as $row)
	{
		$roll_details_array[$row[csf("roll_id")]]['company_name']=$company_arr[$row[csf("company_id")]];
		$roll_details_array[$row[csf("roll_id")]]['company_id']=$row[csf("company_id")];
		$roll_details_array[$row[csf("roll_id")]]['entry_form']=$row[csf("entry_form")];
		if($row[csf("knitting_source")]==1)  
		{
			$roll_details_array[$row[csf("roll_id")]]['knitting_com']=$company_arr[$row[csf("company_id")]];	
		}
		else
		{
			$roll_details_array[$row[csf("roll_id")]]['knitting_com']=$supplier_arr[$row[csf("company_id")]];	
		}
		$roll_details_array[$row[csf("roll_id")]]['body_part']=$body_part[$row[csf("body_part_id")]];
		$roll_details_array[$row[csf("roll_id")]]['body_part_id']=$row[csf("body_part_id")];
		$roll_details_array[$row[csf("roll_id")]]['prod_id']=$row[csf("prod_id")];
		$roll_details_array[$row[csf("roll_id")]]['deter_d']=$constructtion_arr[$row[csf("febric_description_id")]].", ".$composition_arr[$row[csf("febric_description_id")]];
		$roll_details_array[$row[csf("roll_id")]]['yarn_lot']=$row[csf("yarn_lot")];
		
		
		$yean_count="";
		foreach(explode(",",$row[csf("yarn_count")]) as $y_id)
		{
		 if($yean_count=="")	$yean_count=$yean_count_arr[$y_id];
		 else                   $yean_count.=",".$yean_count_arr[$y_id];
		}
		$roll_details_array[$row[csf("roll_id")]]['yarn_count']=$yean_count;
		$roll_details_array[$row[csf("roll_id")]]['grey_id']=$row[csf("grey_id")];
		$roll_details_array[$row[csf("roll_id")]]['master_id']=$row[csf("id")];
		$roll_details_array[$row[csf("roll_id")]]['roll_no']=$row[csf("roll_no")];
		$roll_details_array[$row[csf("roll_id")]]['po_breakdown_id']=$row[csf("po_breakdown_id")];
		$roll_details_array[$row[csf("roll_id")]]['qnty']=number_format($row[csf("qnty")],2,'.','');
		
	}
	$jsroll_details_array= json_encode($roll_details_array);
	echo "var roll_details_array = ". $jsroll_details_array . ";\n";
	
	//$jsbatch_barcode_arr= json_encode($batch_barcode_arr);
	//echo "var batch_barcode_arr = ". $jsbatch_barcode_arr . ";\n";
	
	$data_array=sql_select("SELECT a.job_no, a.buyer_name, b.po_number, b.id as po_id FROM wo_po_details_master a, wo_po_break_down b WHERE a.job_no=b.job_no_mst");
	$po_details_array=array();
	foreach($data_array as $row)
	{
		$po_details_array[$row[csf("po_id")]]['job_no']=$row[csf("job_no")];
		$po_details_array[$row[csf("po_id")]]['buyer_name']=$buyer_name_array[$row[csf("buyer_name")]];
		$po_details_array[$row[csf("po_id")]]['po_number']=$row[csf("po_number")];
	}
	$jspo_details_array= json_encode($po_details_array);
	echo "var po_details_array = ". $jspo_details_array . ";\n";
	
	
	$maximum_roll_sql=sql_select("select a.po_breakdown_id,max(a.roll_no) as maximum_roll
    from pro_roll_details a where a.entry_form in(2,22,62) and a.status_active=1 and a.is_deleted=0 group by a.po_breakdown_id ");
	$maximum_barcode=array();
	foreach($maximum_roll_sql as $m_id)
	{
		$maximum_barcode[$m_id[csf('po_breakdown_id')]]=$m_id[csf('maximum_roll')];
	}
	$jsmaximum_barcode= json_encode($maximum_barcode);
	echo "var maximum_barcode = ". $jsmaximum_barcode . ";\n";
	
	
	$batch_details=sql_select("select a.id,a.barcode_no,a.mst_id,a.dtls_id,a.po_breakdown_id,a.roll_no,a.roll_id,a.qc_pass_qnty,b.roll_wgt
    from pro_roll_details a,pro_grey_batch_dtls b where a.dtls_id=b.id and entry_form=62 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 
	and b.is_deleted=0");
	$for_batch_details=array();	$batch_barcode=array();
	foreach($batch_details as $inf)
	{
		$for_batch_details[$inf[csf("barcode_no")]]['mst_id']=$inf[csf('mst_id')];
		$for_batch_details[$inf[csf("barcode_no")]]['id']=$inf[csf('id')];
		$for_batch_details[$inf[csf("barcode_no")]]['dtls_id']=$inf[csf('dtls_id')];
		$for_batch_details[$inf[csf("barcode_no")]]['po_breakdown_id']=$inf[csf('po_breakdown_id')];
		$for_batch_details[$inf[csf("barcode_no")]]['roll_no']=$inf[csf('roll_no')];
		$for_batch_details[$inf[csf("barcode_no")]]['roll_id']=$inf[csf('roll_id')];
		$for_batch_details[$inf[csf("barcode_no")]]['qnty']=$inf[csf('qnty')];
		$for_batch_details[$inf[csf("barcode_no")]]['reject_qnty']=$inf[csf('reject_qnty')];
		$for_batch_details[$inf[csf("barcode_no")]]['qc_pass_qnty']=$inf[csf('roll_wgt')];
		$barcode_array[$inf[csf("barcode_no")]]=$inf[csf("barcode_no")];	
	}
	$jsbarcode_array= json_encode($barcode_array);
	echo "var barcode_array = ". $jsbarcode_array . ";\n";
	$jsgrey_for_batch_details= json_encode($for_batch_details);
	echo "var for_batch_details_barcode_arr = ".$jsgrey_for_batch_details. ";\n";
	
	$variable_data=sql_select("select company_name,smv_source from variable_settings_production where variable_list in(27) and is_deleted=0 and status_active=1");
	
	$barcode_generation=array();
	foreach($variable_data as $row)
	{
		$barcode_generation[$row[csf('company_name')]]=$row[csf('smv_source')];
	}
	$jsbarcode_generation= json_encode($barcode_generation);
	echo "var barcode_generation = ".$jsbarcode_generation. ";\n";
	
?>
 // alert(compacting_arr)
	function openmypage_mrr()
	{ 
		
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/roll_splitting_entry_controller.php?action=mrr_popup','Receive Popup', 'width=800px,height=350px,center=1,resize=1,scrolling=0','')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var barcode_data=this.contentDoc.getElementById("hidden_system_id").value;//Barcode Nos
			barcode_data=barcode_data.split("_");
			var barcode_nos=barcode_data[2];
			
			$("#txt_system_no").val(barcode_data[0]);
			$("#update_id").val(barcode_data[1]);
			$("#deleted_all_id").val('');
			
			if(barcode_nos!="")
			{
				$("#txt_fabric_description").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['deter_d']);
				$("#txt_lot").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['yarn_lot']);
				$("#txt_count").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['yarn_count']);
				$("#txt_knitting_com").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['knitting_com']);
				$("#txt_bar_code_num").val(barcode_nos);
				$("#txt_buyer").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['po_breakdown_id']]['buyer_name']);
				
				$("#txt_job_no").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['po_breakdown_id']]['job_no']);
				$("#txt_company_name").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['company_name']);
				$("#txt_order_no").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['po_breakdown_id']]['po_number']);
				$("#txt_original_wgt").val(barcode_data[4]);
				$("#txt_original_roll").val(for_batch_details_barcode_arr[barcode_nos]['roll_no']);
				 
				$("#hidden_company_id").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['company_id']);
				$("#hidden_roll_mst").val(for_batch_details_barcode_arr[barcode_nos]['roll_no']);
				
				$("#hidden_entry_form").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['entry_form']);
				$("#hidden_po_breakdown_id").val(for_batch_details_barcode_arr[barcode_nos]['po_breakdown_id']);
				$("#hidden_rollId").val(for_batch_details_barcode_arr[barcode_nos]['roll_id']);
				$("#hidden_table_id").val(for_batch_details_barcode_arr[barcode_nos]['id']);
				$("#hidden_roll_name").val(maximum_barcode[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['master_id']]);
				$("#hidden_dtls_id").val(for_batch_details_barcode_arr[barcode_nos]['dtls_id']);
				$("#hidden_mst_id").val(for_batch_details_barcode_arr[barcode_nos]['mst_id']);
				$("#hidden_barcode").val(barcode_nos);
				$("#hidden_roll_wgt").val(barcode_data[4]);
				
				var company=roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['company_id'];
				if(barcode_generation[company]==2)
				{
				 $("#barcode_generation").val("Send To Printer");
				 $('#barcode_generation').removeAttr("onclick").attr("onclick","fnc_send_printer_text();");
				// onclick="fnc_send_printer_text()	
				}
				else
				{
				 $("#barcode_generation").val("barcode_generation");
				 $('#barcode_generation').removeAttr("onclick").attr("onclick","fnc_bundle_report();");	
				}
				
				
				set_button_status(1, permission, 'fnc_roll_split_entry',1);
				show_list_view(barcode_data[3], 'roll_details_update', 'scanning_tbody','requires/roll_splitting_entry_controller', '' );
		}
	}
}
	function openmypage_barcode()
	{ 
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/roll_splitting_entry_controller.php?&action=barcode_popup','Barcode Popup', 'width=900px,height=350px,center=1,resize=1,scrolling=0','')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var barcode_nos=this.contentDoc.getElementById("hidden_barcode_nos").value; //Barcode Nos
			hidden_company_id
			if(barcode_nos!="")
			{
				
				var new_roll=parseInt(maximum_barcode[for_batch_details_barcode_arr[barcode_nos]['po_breakdown_id']])+1;
				//alert(new_roll)
				$("#txt_lot").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['yarn_lot']);
				$("#txt_fabric_description").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['deter_d']);
				$("#txt_lot").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['yarn_lot']);
				$("#txt_count").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['yarn_count']);
				$("#txt_knitting_com").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['knitting_com']);
				$("#txt_bar_code_num").val(barcode_nos);
				$("#txt_buyer").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['po_breakdown_id']]['buyer_name']);
				
				$("#txt_job_no").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['po_breakdown_id']]['job_no']);
				$("#txt_company_name").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['company_name']);
				$("#txt_order_no").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['po_breakdown_id']]['po_number']);
				$("#txt_original_wgt").val(for_batch_details_barcode_arr[barcode_nos]['qc_pass_qnty']);
				 
				$("#hidden_company_id").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['company_id']);
				$("#hidden_roll_mst").val(for_batch_details_barcode_arr[barcode_nos]['roll_no']);
				
				$("#hidden_entry_form").val(roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['entry_form']);
				$("#hidden_po_breakdown_id").val(for_batch_details_barcode_arr[barcode_nos]['po_breakdown_id']);
				$("#hidden_rollId").val(for_batch_details_barcode_arr[barcode_nos]['roll_id']);
				$("#hidden_table_id").val(for_batch_details_barcode_arr[barcode_nos]['id']);
				$("#hidden_roll_name").val(maximum_barcode[roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['master_id']]);
				$("#rollno_1").attr("placeholder",new_roll);
				$("#hidden_dtls_id").val(for_batch_details_barcode_arr[barcode_nos]['dtls_id']);
				$("#hidden_mst_id").val(for_batch_details_barcode_arr[barcode_nos]['mst_id']);
				$("#hidden_barcode").val(barcode_nos);
				$("#hidden_roll_wgt").val(for_batch_details_barcode_arr[barcode_nos]['qc_pass_qnty']);
				$("#txt_original_roll").val(for_batch_details_barcode_arr[barcode_nos]['roll_no']);
				var company=roll_details_array[for_batch_details_barcode_arr[barcode_nos]['roll_id']]['company_id'];
				if(barcode_generation[company]==2)
				{
				 $("#barcode_generation").val("Send To Printer");
				 $('#barcode_generation').removeAttr("onclick").attr("onclick","fnc_send_printer_text();");	
				}
				else
				{
				 $("#barcode_generation").val("barcode_generation");
				 $('#barcode_generation').removeAttr("onclick").attr("onclick","fnc_bundle_report();");		
				}
			}
		}
	}
	
	function barcode_scan_dtls(is_update,barcode_no)
	{
		var bar_code=trim(barcode_no);
		if( jQuery.inArray( bar_code, scanned_barcode )>-1) 
		{ 
			alert('Sorry! Barcode Already Scanned.'); 
			$('#txt_bar_code_num').val('');
			return; 
		}
		if( jQuery.inArray( bar_code, batch_crated_arr )>-1) 
		{ 
			alert('Sorry! Barcode Already Used in Batch Creation.'); 
			$('#txt_bar_code_num').val('');
			return; 
		}
		//alert(barcode_no)
		if(barcode_no!="")
			{
				var new_roll=parseInt(maximum_barcode[for_batch_details_barcode_arr[barcode_no]['po_breakdown_id']])+1;
				$("#txt_fabric_description").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['deter_d']);
			    $("#txt_lot").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['yarn_lot']);
				$("#txt_count").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['yarn_count']);
				$("#txt_knitting_com").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['knitting_com']);
				$("#txt_bar_code_num").val(barcode_no);
				$("#txt_buyer").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['po_breakdown_id']]['buyer_name']);
				
				$("#txt_job_no").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['po_breakdown_id']]['job_no']);
				$("#txt_company_name").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['company_name']);
				$("#txt_order_no").val(po_details_array[roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['po_breakdown_id']]['po_number']);
				$("#txt_original_wgt").val(for_batch_details_barcode_arr[barcode_no]['qc_pass_qnty']);
				$("#hidden_roll_mst").val(for_batch_details_barcode_arr[barcode_no]['roll_no']);
				$("#hidden_company_id").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['company_id']);	
				$("#hidden_entry_form").val(roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['entry_form']);
				$("#hidden_po_breakdown_id").val(for_batch_details_barcode_arr[barcode_no]['po_breakdown_id']);
				$("#hidden_rollId").val(for_batch_details_barcode_arr[barcode_no]['roll_id']);
				$("#hidden_table_id").val(for_batch_details_barcode_arr[barcode_no]['id']);
				$("#hidden_roll_name").val(maximum_barcode[roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['master_id']]);
				$("#rollno_1").attr("placeholder",new_roll);
				$("#hidden_dtls_id").val(for_batch_details_barcode_arr[barcode_no]['dtls_id']);
				$("#hidden_mst_id").val(for_batch_details_barcode_arr[barcode_no]['mst_id']);
				$("#hidden_barcode").val(barcode_no);
				$("#hidden_roll_wgt").val(for_batch_details_barcode_arr[barcode_no]['qc_pass_qnty']);
				$("#txt_original_roll").val(for_batch_details_barcode_arr[barcode_no]['roll_no']);
				var company=roll_details_array[for_batch_details_barcode_arr[barcode_no]['roll_id']]['company_id'];
				if(barcode_generation[company]==2)
				{
				 $("#barcode_generation").val("Send To Printer");
				 $('#barcode_generation').removeAttr("onclick").attr("onclick","fnc_send_printer_text();");	
				}
				else
				{
				 $("#barcode_generation").val("barcode_generation");
				 $('#barcode_generation').removeAttr("onclick").attr("onclick","fnc_bundle_report();");		
				}
				
			}
		scanned_barcode.push(barcode_no);
		//$('#txt_tot_row').val(row_num);
		//$('#txt_bar_code_num').val('');
		//$('#txt_bar_code_num').focus();
	}
	
	
	
	function generate_report_file(data,action)
	{
		window.open("requires/roll_splitting_entry_controller.php?data=" + data+'&action='+action, true );
	}

	function fnc_roll_split_entry( operation )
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
		
	 
		var j=0; var dataString=''; var prev_batch=''; var prev_color=''; var breakOut = true; var new_batch_no=''; var new_batch_id='';
	
		$("#scanning_tbl_top").find('tbody tr').each(function()
		{
			
			
			var roll_no=$(this).find('input[name="roll_no[]"]').val();
			var barcodeNo=$(this).find('input[name="barcodeNo[]"]').val();
			var update_roll_id=$(this).find('input[name="updateRollId[]"]').val();
			var update_dtls_id=$(this).find('input[name="updateDtlsId[]"]').val();
			var rollWgt=$(this).find('input[name="rollWgt[]"]').val();
			var rollWgt=$(this).find('input[name="rollWgt[]"]').val();
			
			j++;
			
			dataString+='&roll_no_' + j + '=' + roll_no + '&barcodeNo_' + j + '=' + barcodeNo + '&update_roll_id_' + j + '=' + update_roll_id +
			'&rollWgt_' + j + '=' +rollWgt+'&update_dtls_id_' + j + '='+update_dtls_id ;
		});
	
		
		if(j<1)
		{
			alert('No data');
			return;
		}

		for(var p=1;p<=j;p++)
		{
			if(form_validation('rollno_'+p+'*rollWgt_'+p,'New Roll No*Roll Wgt.')==false)
				   {
					return;
				   }	
			
		}
		//alert(dataString);return;
		var data="action=save_update_delete&operation="+operation+'&tot_row='+j+get_submitted_data_string('hidden_company_id*hidden_po_breakdown_id*hidden_rollId*hidden_dtls_id*hidden_mst_id*hidden_barcode*hidden_roll_wgt*hidden_entry_form*hidden_table_id*update_id*txt_system_no*hidden_entry_form*hidden_roll_mst*txt_original_wgt*deleted_all_id*txt_bar_code_num',"../")+dataString;
		//alert(data)
		freeze_window(operation);
		
		http.open("POST","requires/roll_splitting_entry_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange =fnc_roll_split_entry_info;
	}

	function fnc_roll_split_entry_info()
	{
		if(http.readyState == 4) 
		{
			
			var response=trim(http.responseText).split('**');
			show_msg(response[0]);
			
			if((response[0]==0 || response[0]==1))
			{
				document.getElementById('update_id').value = response[1];
				document.getElementById('txt_system_no').value = response[2];
				add_dtls_data( response[3]);
				set_button_status(1, permission, 'fnc_roll_split_entry',1);
				
			}
			
			release_freezing();
		}
	}
	
	
	

	
	function add_dtls_data( data )
	{
		
		var barcode_datas=data.split(",");
		for(var k=0; k<barcode_datas.length; k++)
		{
			var datas=barcode_datas[k].split("__");
			var id=k+1;
			
			$("#updateRollId_"+id).val(datas[2]);
			$("#updateDtlsId_"+id).val(datas[1]);
			$("#barcodeNo_"+id).val(datas[0]);
		
		}
		
	}


	
	
	
		function add_break_down_tr( i )
		{ 
			
				var row_num=$('#scanning_tbody tr').length;
				var maximum_roll=$("#hidden_roll_name").val();
				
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
				
				//$('#txtOrginal_'+row_num).removeAttr("value").attr("value","0");
				
				$('#tr_'+ row_num).find("td:eq(0)").removeAttr('id').attr('id','txtSl_'+row_num);
				
				$('#rollno_'+row_num).removeAttr("value").attr("value","");
				//$('#roll_no_'+row_num).removeAttr("value").attr("value","");
				/*$('#txtGreyQnty_'+row_num).removeAttr("value").attr("value","");check_roll_no
				$('#txtRejectQnty_'+row_num).removeAttr("value").attr("value","");
				$('#txtRoll_'+row_num).removeAttr("onBlur").attr("onBlur","roll_duplication_check("+row_num+");");
				$('#txtRollTableId_'+row_num).val('');
				$('#txtBarcodeNo_'+row_num).val('');*/
				$('#increase_'+row_num).removeAttr("value").attr("value","+");
				$('#txtSl_'+row_num).text(row_num);	
				$('#increase_'+row_num).removeAttr("value").attr("value","+");
				$('#decrease_'+row_num).removeAttr("value").attr("value","-");
				$('#rollWgt_'+row_num).removeAttr("value").attr("value","");
				$('#barcodeNo_'+row_num).removeAttr("value").attr("value","");
				$('#updateDtlsId_'+row_num).removeAttr("value").attr("value","");
				$('#updateRollId_'+row_num).removeAttr("value").attr("value","");
				
				$('#rollno_'+row_num).removeAttr("onBlur").attr("onBlur","check_roll_no("+row_num+");");
				$('#rollWgt_'+row_num).removeAttr("onBlur").attr("onBlur","check_qty("+row_num+");");
				$('#increase_'+row_num).removeAttr("onclick").attr("onclick","add_break_down_tr("+row_num+");");
				$('#decrease_'+row_num).removeAttr("onclick").attr("onclick","fn_deleteRow("+row_num+");");
				
				//$('#txt_tot_row').val(row_num);
				//set_all_onclick();
			
		}
		
		function fn_deleteRow(rowNo) 
		{ 
			if(rowNo!=1)
			{
				var deleted_id=$("#deleted_all_id").val();
				var roll_id=$("#updateRollId_"+rowNo).val();
				var dtls_id=$("#updateDtlsId_"+rowNo).val();
				var roll_wgt=$("#rollWgt_"+rowNo).val();
				
				if(trim(deleted_id)!="") { deleted_id=deleted_id+","+roll_id+"**"+dtls_id+"**"+roll_wgt;}
				else  deleted_id=roll_id+"**"+dtls_id;
				$("#deleted_all_id").val(deleted_id);	
					
				$("#tr_"+rowNo).remove();
			}
		}
		
		$('#txt_bar_code_num').live('keydown', function(e) {
		if (e.keyCode === 13) 
		{
			e.preventDefault();
			var bar_code=$('#txt_bar_code_num').val();
			barcode_scan_dtls(0,bar_code);
			//$('#txt_bar_code_num').val('');
			//set_all_onclick();
		}
	});
	function check_qty(id)
	{
		
		var	roll_weight=parseInt($("#rollWgt_"+id).val());
		var	original_wgt=parseInt($("#txt_original_wgt").val());
		total_row=$("#scanning_tbody tr").length;
		if(roll_weight>=original_wgt)
		{
		alert("Total weight of all splitted rolls must be less than original roll");
		$("#rollWgt_"+id).val('');
		return;
		}
	   var total_wight=0; var j=0;
		for(j=1;j<=total_row;j++)
		{
			total_wight=total_wight+parseInt($("#rollWgt_"+j).val());
		}		
		if(total_wight>=original_wgt)
		{
		alert("Total weight of all splitted rolls must be less than original roll");
		$("#rollWgt_"+id).val('');
		}
		
	}
    
    
    function check_roll_no(id)
	{
		roll_no=parseInt($("#rollno_"+id).val());
		var maximum_roll=parseInt($("#hidden_roll_name").val());
		total_row=$("#scanning_tbody tr").length;
		
		if(roll_no<=maximum_roll)
		{
			alert("Roll No must be getter than "+maximum_roll);
			$("#rollno_"+id).val('');
		}
	
		var j=0;
		for(j=1;j<=total_row;j++)
		{
			
			if(id!=j)
			{
				if(parseInt($("#rollno_"+j).val())==roll_no)
				{
					alert("Duplicate entry");
					$("#rollno_"+id).val('');
				}
			}
			
		}
	}
	
	function coursor_focus()
	{
		$("#txt_bar_code_num").focus();
	}
	
	
	
	
	
	function fnc_bundle_report()
	{
		var data="";
		var error=1;
		$("input[name=chkBundle]").each(function(index, element) {
			if( $(this).prop('checked')==true)
			{
				error=0;
				var idd=$(this).attr('id').split("_");
				if(data=="") data=$('#updateRollId_'+idd[1] ).val(); else data=data+","+$('#updateRollId_'+idd[1] ).val();
				$('#hiddenid_'+idd[2] ).val();
			}
			
		});
	
		if( error==1 )
		{
			alert('No data selected');
			return;
		}
		
		window.open("requires/roll_splitting_entry_controller.php?data=" + data+'&action=report_barcode_generation', true );
		//var url=return_ajax_request_value(data, "print_report_bundle_barcode", "requires/roll_splitting_entry_controller");
		//window.open(url,"##");
		
	}
	
	
	function fnc_send_printer_text()
		{
			var data="";
			var error=1;
			$("input[name=chkBundle]").each(function(index, element) {
				if( $(this).prop('checked')==true)
				{
					
					error=0;
					var idd=$(this).attr('id').split("_");
					if(data=="") data=$('#updateRollId_'+idd[1] ).val(); else data=data+","+$('#updateRollId_'+idd[1] ).val();
					//$('#hiddenid_'+idd[2] ).val();
				}
			});
		
			if( error==1 )
			{
				alert('No data selected');
				return;
			}
		
			var url=return_ajax_request_value(data, "report_barcode_text_file", "requires/roll_splitting_entry_controller");
			window.open('requires/'+trim(url)+".zip","##");
		}
	
	
	
	
	
	
	
</script>
</head>
<body onLoad="set_hotkey();coursor_focus()">
    <div align="center" style="width:100%;">
		<? echo load_freeze_divs ("../../",$permission); ?>
        <form name="rollscanning_1" id="rollscanning_1"  autocomplete="off"  >
            <fieldset style="width:810px;">
				<legend>Roll Scanning</legend>
                <br>
                <table cellpadding="0" cellspacing="2" width="800">
                	<tr>
                        <td align="right" colspan="3"><strong>System Number</strong>&nbsp;&nbsp;
                        </td>
                         <td colspan="3">
                            <input type="text" name="txt_system_no" id="txt_system_no" class="text_boxes" style="width:140px;" onDblClick="openmypage_mrr()" placeholder="Browse"/>
                            <input type="hidden" name="update_id" id="update_id" />
                            <input type="hidden" name="deleted_all_id" id="deleted_all_id" />
                        </td>
                     </tr>
                    
                     <tr>
                        <td align="right"><strong>Barcode Number</strong>&nbsp;&nbsp;
                        </td>
                        <td>
                            <input type="text" name="txt_bar_code_num" id="txt_bar_code_num" class="text_boxes" style="width:140px;" onDblClick="openmypage_barcode()" placeholder="Browse/Write/scan"/>
                        </td>
                         <td  align="right">Fabric Description</td>
                         <td colspan="3" align="left">
                         <input type="text" name="txt_fabric_description" id="txt_fabric_description" class="text_boxes" style="width:410px;"  placeholder="Display" disabled/>
                         </td>
                    </tr>
                    <tr>
                    	<td  align="right">Yarn Lot</td>
                        <td  align="left">
                             <input type="text" name="txt_lot" id="txt_lot" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                         <td  align="right">Count</td>
                         <td  align="left">
                             <input type="text" name="txt_count" id="txt_count" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                         <td  align="right">Knitting Company</td>
                         <td  align="left">
                             <input type="text" name="txt_knitting_com" id="txt_knitting_com" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                     </tr>
                     <tr>
                    	<td  align="right">Buyer</td>
                        <td  align="left">
                             <input type="text" name="txt_buyer" id="txt_buyer" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                         <td  align="right">Job No</td>
                         <td  align="left">
                             <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                         <td  align="right">Order No</td>
                         <td  align="left">
                             <input type="text" name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                     </tr>
                     <tr>
                    	<td  align="right">Company</td>
                        <td  align="left">
                             <input type="text" name="txt_company_name" id="txt_company_name" class="text_boxes" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                         <td  align="right">Original Wgt</td>
                         <td  align="left">
                             <input type="text" name="txt_original_wgt" id="txt_original_wgt" class="text_boxes_numeric" style="width:140px;"  placeholder="Display" disabled/>
                         </td>
                         <td  align="right">Original Roll</td>
                         <td  align="left">
      						   <input type="text" name="txt_original_roll" id="txt_original_roll" class="text_boxes_numeric" style="width:140px;"  placeholder="Display" disabled/>
                               <input type="hidden" name="hidden_company_id" id="hidden_company_id"/>
                               <input type="hidden" name="hidden_roll_name" id="hidden_roll_name"/>
                                <input type="hidden" name="hidden_mst_id" id="hidden_mst_id"/>
                                <input type="hidden" name="hidden_dtls_id" id="hidden_dtls_id"/>
                                <input type="hidden" name="hidden_po_breakdown_id" id="hidden_po_breakdown_id"/>
                                <input type="hidden" name="hidden_entry_form" id="hidden_entry_form"/>
                                <input type="hidden" name="hidden_rollId" id="hidden_rollId"/>
                                <input type="hidden" name="hidden_barcode" id="hidden_barcode"/>
                                <input type="hidden" name="hidden_roll_wgt" id="hidden_roll_wgt"/>
                                <input type="hidden" name="hidden_table_id" id="hidden_table_id"/>
                                <input type="hidden" name="hidden_roll_mst" id="hidden_roll_mst"/>
                               
                         </td>
                     </tr>
                  
                  
                </table>
                <br>
                <table cellpadding="0" width="600" cellspacing="0" border="1" id="scanning_tbl_top" class="rpt_table" rules="all">
                    <thead>
                    	<th width="40">SL</th>
                        <th width="120">New Roll No</th>
                        <th width="60">Roll Wgt.</th>
                        <th width="180">Barcode No</th>
                        <th width="100"></th>
                        <th>Report &nbsp;</th>
                    </thead>
                    <tbody id="scanning_tbody">
                        	<tr id="tr_1" align="center" valign="middle">
                                <td width="40" id="txtSl_1">1</td>
                                <td width="100" >
                                <input type="text" name="roll_no[]" id="rollno_1" style="width:80px" class="text_boxes_numeric" onBlur="check_roll_no(1)"/>
                                </td>
                                <td width="60" >
                                <input type="text" name="rollWgt[]" id="rollWgt_1" style="width:50px" class="text_boxes_numeric"   onBlur="check_qty(1)"/>
                                </td>
                                <td width="180" >
                                <input type="text" name="barcodeNo[]" id="barcodeNo_1" style="width:150px" class="text_boxes"  placeholder="Display" readonly/>
                                </td>
                                <td id="button_1" align="center">
                                 <input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(1)" />
                                 <input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(1);" />
                                 <input type="hidden" name="updateRollId[]" id="updateRollId_1"/>
                                 <input type="hidden" name="updateDtlsId[]" id="updateDtlsId_1"/>
                                 
                                   
                                </td>
                                <td> <input id="chkBundle_1" type="checkbox" name="chkBundle" ></td>
                            </tr>
                           
                        </tbody>
                 </table>
                 <table cellpadding="0" width="600" cellspacing="0" border="1" id="scanning_tbl_top" class="rpt_table" rules="all">
                	<tbody>
                    	<tr>
                            <td colspan="6" align="center" class="button_container">
                            <? 
                                echo load_submit_buttons($permission, "fnc_roll_split_entry", 0,0,"",1);//set_auto_complete(1);
                            ?>
                             <input type="button" value="Barcode Generation" id="barcode_generation" class="formbutton"  onClick="fnc_bundle_report()"/>
                            </td>
                        
                   </tbody>
                 </table>
			</fieldset>
			
        </form>	 
    </div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
