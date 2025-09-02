<?
/*-------------------------------------------- Comments -----------------------
Purpose			: 	This Form Will Create Work Order [Booking] Report.
Functionality	:	
JS Functions	:
Created by		:	Kausar 
Creation date 	: 	29-12-2013
Updated by 		: 		
Update date		: 		   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;

//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Work Order [Booking] Report", "../../", 1, 1,$unicode,1,1);
?>	
<script>

if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  
var permission = '<? echo $permission; ?>';	

	var tableFilters = 
	{
		col_20: "none",
		col_6: "select",
		col_operation: {
		id: ["tot_fin_fab_qnty"],
		col: [18],
		operation: ["sum"],
		write_method: ["innerHTML"]
		}
	} 
	
	var tableFilters1 = 
	{
		col_18: "none",
		col_6: "select",
		col_operation: {
		id: ["tot_fin_fab_qnty","tot_grey_fab_qnty"],
		col: [18,19],
		operation: ["sum","sum"],
		write_method: ["innerHTML","innerHTML"]
		}
	} 

	function openmypage_job()
	{
		if(form_validation('cbo_company_id','Company Name')==false)
		{
			return;
		}
		else
		{	
			var data = $("#cbo_company_id").val()+"_"+$("#cbo_buyer_id").val()+"_"+$("#cbo_job_year_id").val();
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/wo_or_fabric_booking_report_controller.php?data='+data+'&action=job_no_popup', 'Job No Search', 'width=700px,height=420px,center=1,resize=0,scrolling=0','../')
			emailwindow.onclose=function()
			{
				var theemailid=this.contentDoc.getElementById("txt_job_id");
				var response=theemailid.value.split('_');
				if ( theemailid.value!="" )
				{
					//alert (response[0]);
					freeze_window(5);
					$("#hidd_job_id").val(response[0]);
					$("#txt_job_no").val(response[1]);
					release_freezing();
				}
			}
		}
	}
	
	function openmypage_wo()
	{
		if(form_validation('cbo_company_id*cbo_category_id','Company Name*Item Category')==false)
		{
			return;
		}
		else
		{	
			var data = $("#cbo_company_id").val()+"_"+$("#cbo_buyer_id").val()+"_"+$("#cbo_year_id").val()+"_"+$("#cbo_category_id").val()+"_"+$("#cbo_wo_type").val();
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/wo_or_fabric_booking_report_controller.php?data='+data+'&action=wo_no_popup', 'Wo No Search', 'width=650px,height=420px,center=1,resize=0,scrolling=0','../')
			emailwindow.onclose=function()
			{
				var theemailid=this.contentDoc.getElementById("txt_wo_id");
				var theemailval=this.contentDoc.getElementById("txt_wo_no");
				//var response=theemailid.value.split('_');
				if ( theemailval.value!="" )
				{
					//alert (response[0]);
					freeze_window(5);
					$("#hidd_wo_id").val(theemailid.value);
					$("#txt_wo_no").val(theemailval.value);
					release_freezing();
				}
			}
		}
	}
		
	function openmypage_po()
	{
		if(form_validation('cbo_company_id','Company Name')==false)
		{
			return;
		}
		else
		{	
			var data = $("#cbo_company_id").val()+"_"+$("#cbo_buyer_id").val()+"_"+$("#txt_job_no").val();
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/wo_or_fabric_booking_report_controller.php?data='+data+'&action=po_no_popup', 'PO No Search', 'width=500px,height=420px,center=1,resize=0,scrolling=0','../')
			emailwindow.onclose=function()
			{
				var theemailid=this.contentDoc.getElementById("txt_po_id");
				var theemailval=this.contentDoc.getElementById("txt_po_val");
				if (theemailid.value!="" || theemailval.value!="")
				{
					//alert (theemailid.value);
					freeze_window(5);
					$("#hidd_po_id").val(theemailid.value);
					$("#txt_po_no").val(theemailval.value);
					release_freezing();
				}
			}
		}
	}
	
	function fn_report_generated(operation)
	{
		if(form_validation('cbo_company_id*cbo_category_id','Company Name*Item Category')==false)
		{
			return;
		}
		else
		{	
			var report_title=$( "div.form_caption" ).html();
			var data="action=report_generate"+get_submitted_data_string('cbo_company_id*cbo_buyer_id*cbo_category_id*cbo_wo_type*cbo_year_id*txt_wo_no*hidd_wo_id*cbo_job_year_id*txt_job_no*hidd_job_id*hidd_po_id*txt_date_from*txt_date_to*txt_internal_ref*txt_file_no*txt_date_category',"../../")+'&report_title='+report_title;
			freeze_window(3);
			http.open("POST","requires/wo_or_fabric_booking_report_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fn_report_generated_reponse;
		}
	}
	
	function fn_report_generated_reponse()
	{
		if(http.readyState == 4) 
		{
			var reponse=trim(http.responseText).split("****");
			//var tot_rows=reponse[2];
			$('#report_container2').html(reponse[0]);
			document.getElementById('report_container').innerHTML=report_convert_button('../../');
			
	 		show_msg('3');
			
			var cat_id=$("#cbo_category_id").val();
			if(cat_id==2)
			{
				setFilterGrid("table_body",-1,tableFilters);
			}
			else if(cat_id==4)
			{
				setFilterGrid("table_body",-1,tableFilters1);
			}
			else if(cat_id==24)
			{
				setFilterGrid("table_body",-1,tableFilters);
			}
			release_freezing();
		}
	}
	
	
	function openmypage_job_color_size(page_link,title)
	{
		//alert("monzu");
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=1050px,height=450px,center=1,resize=1,scrolling=0','../')
		emailwindow.onclose=function()
		{
		}
	}
	
	function generate_fabric_report(type,booking_no,company_id,order_id,fabric_nature,fabric_source,job_no,approved,category,is_short,emb_name,item_number_id)
	{
		if(category==2)//Knit Finish Fabrics
		{
			if(type==4)//sample booking without order
			{
				var data="action=show_fabric_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'";	
							
				http.open("POST","../../order/woven_order/requires/sample_booking_non_order_controller.php",true);			
			}
			else
			{
				var data="action=show_fabric_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&txt_order_no_id='+"'"+order_id+"'"+
							'&cbo_fabric_natu='+"'"+fabric_nature+"'"+
							'&cbo_fabric_source='+"'"+fabric_source+"'"+
							'&id_approved_id='+"'"+approved+"'"+
							'&txt_job_no='+"'"+job_no+"'";
				if(type==1)	//short fabric booking
				{			
					http.open("POST","../../order/woven_order/requires/short_fabric_booking_controller.php",true);
				}
				else if(type==2) //main fabric booking
				{
					http.open("POST","../../order/woven_order/requires/fabric_booking_controller.php",true);
				}
				else // sample booking
				{
					http.open("POST","../../order/woven_order/requires/sample_booking_controller.php",true);
				}
			}
		}
		else if(category==4) //Accessories
		{
			if(type==4) // trims sample booking without order
			{
				var data="action=show_fabric_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'";	
							
				http.open("POST","../../order/woven_order/requires/trims_sample_booking_without_order_controller.php",true);			
			}
			else
			{
				var data="action=show_trim_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'"+
							'&cbo_isshort='+"'"+is_short+"'";
				if(type==1)	//short trim booking
				{			
					http.open("POST","../../order/woven_order/requires/short_trims_booking_controller.php",true);
				}
				else if(type==2) // main trim booking
				{
					http.open("POST","../../order/woven_order/requires/trims_booking_controller.php",true);
				}
				else // sample trim booking
				{
					http.open("POST","../../order/woven_order/requires/trims_sample_booking_with_order_controller.php",true);
				}
			}
		}
		else if(category==12) //Services - Fabric
		{
			/*if(type==4)
			{
				var data="action=show_fabric_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'";	
							
				http.open("POST","../../order/woven_order/requires/trims_sample_booking_without_order_controller.php",true);			
			}
			else
			{*/
				var data="action=show_trim_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'"+
							'&cbo_isshort='+"'"+is_short+"'";
				/*if(type==1)	
				{			
					http.open("POST","../../order/woven_order/requires/short_trims_booking_controller.php",true);
				}
				else */if(type==2) // service booking main
				{
					http.open("POST","../../order/woven_order/requires/service_booking_controller.php",true);
				}/*
				else
				{
					http.open("POST","../../order/woven_order/requires/trims_sample_booking_with_order_controller.php",true);
				}*/
			//}
		}
		else if(category==24) //Services - Yarn Dyeing
		{
			/*if(type==4)
			{
				var data="action=show_fabric_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'";	
							
				http.open("POST","../../order/woven_order/requires/trims_sample_booking_without_order_controller.php",true);			
			}
			else
			{*/
				var data="action=show_trim_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'"+
							'&cbo_isshort='+"'"+is_short+"'";
				/*if(type==1)	
				{			
					http.open("POST","../../order/woven_order/requires/short_trims_booking_controller.php",true);
				}
				else */if(type==2) // yarn dyeing charge booking
				{
					http.open("POST","../../order/woven_order/requires/yarn_dyeing_charge_booking_controller.php",true);
				}/*
				else
				{
					http.open("POST","../../order/woven_order/requires/trims_sample_booking_with_order_controller.php",true);
				}*/
			//}
		}
		else if(category==25) //Services - Embellishment
		{
			/*if(type==4)
			{
				var data="action=show_fabric_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&id_approved_id='+"'"+approved+"'";	
							
				http.open("POST","../../order/woven_order/requires/trims_sample_booking_without_order_controller.php",true);
			}
			else
			{*/
			
				var data="action=show_trim_booking_report"+
							'&txt_booking_no='+"'"+booking_no+"'"+
							'&txt_job_no='+"'"+job_no+"'"+
							'&cbo_company_name='+"'"+company_id+"'"+
							'&txt_order_no_id='+"'"+order_id+"'"+
							'&cbo_booking_natu='+"'"+emb_name+"'"+
							'&cbo_gmt_item='+"'"+item_number_id+"'"+
							'&id_approved_id='+"'"+approved+"'";
							
				/*if(type==1)	
				{			
					http.open("POST","../../order/woven_order/requires/short_trims_booking_controller.php",true);
				}
				else */if(type==2) // main print booking
				{
					http.open("POST","../../order/woven_order/requires/print_booking_controller.php",true);
				}/*
				else
				{
					http.open("POST","../../order/woven_order/requires/trims_sample_booking_with_order_controller.php",true);
				}*/
			//}
		}		
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = generate_fabric_report_reponse;
	}

	function generate_fabric_report_reponse()
	{
		if(http.readyState == 4) 
		{
			var w = window.open("Surprise", "#");
			var d = w.document.open();
			d.write('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><title></title></head><body>'+http.responseText+'</body</html>');//<link rel="stylesheet" href="../../css/style_common.css" type="text/css" />
			d.close();
		}
	}	

</script>
</head>
<body onLoad="set_hotkey();">
<div style="width:100%;" align="center">
    <? echo load_freeze_divs ("../../",$permission); ?>    		 
    <form name="wofbreport_1" id="wofbreport_1" autocomplete="off" > 
    <h3 style="width:1280px; margin-top:20px;" align="left" id="accordion_h1" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel', '')"> -Search Panel</h3>
        <div id="content_search_panel" >
            <fieldset style="width:1380px;">
            <table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
                <thead>   
                    <th width="110" class="must_entry_caption">Item Category</th>
                    <th width="110">Wo Type</th>
                    <th width="150" class="must_entry_caption">Company Name</th>
                    <th width="130">Buyer</th>
                    <th width="60">Wo Year</th>
                    <th width="75">Wo No.</th>
                    <th width="60">Job Year</th>
                    <th width="75">Job No.</th>
                    <th width="75">PO No.</th>
                    <th width="80">Internal Ref.</th>
                    <th width="80">File No</th>
                    <th width="">Date</th>
                    <th>Date Category</th>
                    <th width="70"><input type="reset" id="reset_btn" class="formbutton" style="width:70px" value="Reset" onClick="reset_form('wofbreport_1','report_container*report_container2','','','')" /></th>
                </thead>
                 <tbody>
                    <tr>
                        <td>
							<? 
								echo create_drop_down( "cbo_category_id", 110, $item_category,"", 1, "--Select Category--", $selected, "",0,"","" );
                            ?>
                        </td>
                        <td>
							<? 
								$wo_type=array(1=>"Short",2=>"Main",3=>"Sample With Order",4=>"Sample Non Order");
								echo create_drop_down( "cbo_wo_type", 110, $wo_type,"", 1, "--All--", $selected, "",0,"","" );
                            ?>
                        </td>
                        <td> 
							<?
								echo create_drop_down( "cbo_company_id", 150, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down('requires/size_and_color_break_report_controller', this.value, 'load_drop_down_buyer', 'buyer_td' );" );
                            ?>
                        </td>
                        <td id="buyer_td">
							<? 
								echo create_drop_down( "cbo_buyer_id", 130, $blank_array,"", 1, "--Select Buyer--", $selected, "",1,"" );
                            ?>
                        </td>
                        <td>
							<? 
								$selected_year=date("Y");
								echo create_drop_down( "cbo_year_id", 60, $year,"", 1, "--Year--", $selected_year, "",0,"","" );
                            ?>
                        </td>
                        <td>
                            <input type="text" name="txt_wo_no" id="txt_wo_no" class="text_boxes" style="width:70px" placeholder="Browse" onDblClick="openmypage_wo();" readonly />
                            <input type="hidden" id="hidd_wo_id" name="hidd_wo_id" style="width:50px" />
                        </td>
                        <td>
							<? 
								$selected_year=date("Y");
								echo create_drop_down( "cbo_job_year_id", 60, $year,"", 1, "--Year--", $selected_year, "",0,"","" );
                            ?>
                        </td>
                        <td>
                            <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:70px" placeholder="Double Click" onDblClick="openmypage_job();" readonly />
                            <input type="hidden" id="hidd_job_id" name="hidd_job_id" style="width:50px" />
                        </td>
                        <td>
                            <input type="text" name="txt_po_no" id="txt_po_no" class="text_boxes" style="width:70px" placeholder="Double Click" onDblClick="openmypage_po();" readonly />
                            <input type="hidden" id="hidd_po_id" name="hidd_po_id" style="width:50px" />
                        </td>
                        
                        <td><input name="txt_internal_ref" id="txt_internal_ref" class="text_boxes" style="width:70px"></td>
                      	<td><input name="txt_file_no" id="txt_file_no" class="text_boxes" style="width:70px"></td>
                         
                        <td align="center">
                            <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:60px" placeholder="From Date" > To
                            <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:60px"  placeholder="To Date"  >
                        </td>
                        <td>
							<? 
								$date_cat=array(1=>'Booking Date',2=>'Delivery Date');
								$selected_year=1;
								echo create_drop_down( "txt_date_category", 100, $date_cat,"", 0, "--All--", 1, "",0,"","" );
                            ?>
                        </td>
                        <td align="center">
                            <input type="button" id="show_button" class="formbutton" style="width:70px" value="Show" onClick="fn_report_generated(0)" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="14" align="center">
                            <? echo load_month_buttons(1); ?>
                        </td>
                    </tr>
                </tbody>
            </table> 
        	</fieldset>
        </div>
        <div id="report_container" align="center"></div>
        <div id="report_container2" align="left"></div>
    </form> 
</div>
   <div style="display:none" id="data_panel"></div>
</body>
<script>//set_multiselect('cbo_wo_type','0','0','','0');</script>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
