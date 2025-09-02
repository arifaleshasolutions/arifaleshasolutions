<?
/*-------------------------------------------- Comments -----------------------
Purpose			: 	This Form Will Create Order wise Production Report.
Functionality	:	
JS Functions	:
Created by		:	Ashraf/Jahid 
Creation date 	: 	1-04-2013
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
echo load_html_head_contents("Order Wise Production Report", "../../", 1, 1,$unicode,'','');

?>	
<script>

if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  
var permission = '<? echo $permission; ?>';
 
	var tableFilters1 = 
	{
		col_46:'none',
		col_operation: { 
			id: ["total_order_quantity","total_cutting","total_print_issue","total_print_receive","total_emb_issue","total_emb_receive","total_wash_issue","total_wash_receive","total_sp_issue","total_sp_receive","total_sewing_input","total_sewing_out","total_subcon_sewing_input","total_subcon_sewing_out","total_sewing_input_all_qnty","total_sewing_output_all_qnty","total_iron_qnty","total_re_iron_qnty","total_finish_qnty","total_rej_value_td","total_out","total_shortage"],
			col: [7,13,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,33,34,35],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}

	var tableFilters2 = 
	{
		col_46:'none',
		col_operation: { 
			id: ["total_order_quantity","plan_cut_qnty","total_cutting","short_excess_cut","total_print_issue","total_print_receive","total_emb_issue","total_emb_receive","total_sp_issue","total_sp_receive","total_sewing_input","total_sewing_out","total_subcon_sewing_input","total_subcon_sewing_out","total_sewing_input_all_qnty","total_sewing_output_all_qnty","total_wash_issue","total_wash_receive","total_iron_qnty","total_re_iron_qnty","total_finish_qnty","total_rej_value_td","total_out","total_shortage"],
			col: [10,15,16,17,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,38,39,40],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}
	var tableFilters3 = 
	{
		col_46:'none',
		col_operation: { 
			id: ["total_order_quantity","total_plan_cutting","total_cutting","short_access_cut","total_print_issue_in","total_print_issue_out","total_print_receive_in","total_print_receive_out","total_emb_issue_in","total_emb_issue_out","total_emb_receive_in","total_emb_receive_out","total_sp_issue","total_sp_receive","total_sewing_input","total_sewing_out","total_subcon_sewing_input","total_subcon_sewing_out","total_sewing_input_all_qnty","total_sewing_output_all_qnty","total_wash_issue","total_wash_receive","total_iron_qnty","total_re_iron_qnty","finish_qnty_inhouse","finish_qnty_subcon","total_finish_qnty","total_rej_value_td","total_exfact","total_shortage"],
			col: [8,12,13,14,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,41,42,43],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}
			
function fn_report_generated(type)
{
	if (form_validation('cbo_company_name','Comapny Name')==false)//*txt_date_from*txt_date_to----*From Date*To Date
	{
		return;
	}
	else
	{
		
		var data="action=report_generate"+"&type="+type+get_submitted_data_string('cbo_garments_nature*cbo_company_name*cbo_buyer_name*cbo_location*cbo_floor*txt_date_from*txt_date_to*cbo_job_year*txt_style_ref*txt_style_ref_id*txt_order*txt_order_id*shipping_status',"../../");
		freeze_window(3);
		http.open("POST","requires/order_wise_production_report_format2_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fn_report_generated_reponse;
	}
}
	

function fn_report_generated_reponse()
{
 	if(http.readyState == 4) 
	{
  		var reponse=trim(http.responseText).split("**");
		//alert(reponse[0]); 
		show_msg('3');
		release_freezing();
		$('#report_container2').html(reponse[0]);
		document.getElementById('report_container').innerHTML=report_convert_button('../../'); 
		append_report_checkbox('table_header_1',1);
		if(reponse[1]==0)
		{
			setFilterGrid("table_body",-1,tableFilters1);
		}
		else if(reponse[1]==1)
		{
			setFilterGrid("table_body",-1,tableFilters2);
		}
		else
		{
			setFilterGrid("table_body",-1,tableFilters3);
		}
	
 	}
	
}


function openmypage_remark(po_break_down_id,item_id,country_id,action)
{
	
	var garments_nature = $("#cbo_garments_nature").val();
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&country_id='+country_id+'&action='+action, 'Remarks Veiw', 'width=550px,height=450px,center=1,resize=0,scrolling=0','../');
}

function openmypage_color_countyr_remark(po_break_down_id,item_id,country_id,color_id,action)
{
	
	var garments_nature = $("#cbo_garments_nature").val();
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&country_id='+country_id+'&color_id='+color_id+'&action='+action, 'Remarks Veiw', 'width=550px,height=450px,center=1,resize=0,scrolling=0','../');
}

function openmypage_order(po_break_down_id,company_name,item_id,country_id,action)
{
	//var garments_nature = $("#cbo_garments_nature").val();
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&company_name='+company_name+'&item_id='+item_id+'&country_id='+country_id+'&action='+action, 'Order Quantity', 'width=750px,height=350px,center=1,resize=0,scrolling=0','../');
}

function openmypage_order_country(po_break_down_id,company_name,item_id,country_id,color_id,action)
{
	//var garments_nature = $("#cbo_garments_nature").val();
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&company_name='+company_name+'&item_id='+item_id+'&country_id='+country_id+'&color_id='+color_id+'&action='+action, 'Order Quantity', 'width=750px,height=350px,center=1,resize=0,scrolling=0','../');
}



function openmypage_rej(po_id,item_id,action,country_id,color_id,reportType,rpt_leb)
{
	//alert(country_id);
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_format2_controller.php?po_id='+po_id+'&item_id='+item_id+'&action='+action+'&country_id='+country_id+'&color_id='+color_id+'&reportType='+reportType+'&country_id='+country_id, 'Reject Quantity', 'width=510px,height=350px,center=1,resize=0,scrolling=0','../');
}
		

function openmypage(po_break_down_id,item_id,action,location_id,floor_id,dateOrLocWise,country_id)
{
	if(action==2 || action==3)
		var popupWidth = "width=420px,height=350px,";
	else if (action==10)
		var popupWidth = "width=550px,height=420px,";
	else
		var popupWidth = "width=750px,height=420px,";
	
	if (action==2)
	{
		var popup_caption="Embl. Issue Details";
	}
	else if (action==3)
	{
		var popup_caption="Embl. Rec. Details";
	}
	else
	{
		var popup_caption="Production Quantity";
	}
		
	emailwindow=dhtmlmodal.open('EmailBox','iframe','requires/order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&action='+action+'&location_id='+location_id+'&floor_id='+floor_id+'&dateOrLocWise='+dateOrLocWise+'&country_id='+country_id, popup_caption, popupWidth+'center=1,resize=0,scrolling=0','../');
	
}

function openmypage_popup(po_break_down_id,item_id,country_id,color_id,prod_popup_type,prod_popup_lelel,action)
{
	if (prod_popup_type==1)
	{
		var popup_caption="Cutting Qnty Details";
	}
	else if (prod_popup_type==2)
	{
		var popup_caption="Embl. Issue. Details";
	}
	else if (prod_popup_type==3)
	{
		var popup_caption="Embl. Rec. Details";
	}
	else if (prod_popup_type==4)
	{
		var popup_caption="Sewing Input Details";
	}
	else if (prod_popup_type==5)
	{
		var popup_caption="Sewing Output Details";
	}
	else if (prod_popup_type==7)
	{
		var popup_caption="Iron Details";
	}
	else if (prod_popup_type==8)
	{
		var popup_caption="Finish Details";
	}
	else
	{
		var popup_caption="Ex-fact Details";
	}
		
	emailwindow=dhtmlmodal.open('EmailBox','iframe','requires/order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&country_id='+country_id+'&color_id='+color_id+'&prod_popup_type='+prod_popup_type+'&prod_popup_lelel='+prod_popup_lelel+'&action='+action, popup_caption, 'width=500px,height=250px,center=1,resize=0,scrolling=0','../');
	
}

function openmypage_rej_show(po_id,item_id,action,location_id,floor_id,reportType,country_id)
{
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_format2_controller.php?po_id='+po_id+'&item_id='+item_id+'&action='+action+'&location_id='+location_id+'&floor_id='+floor_id+'&reportType='+reportType+'&country_id='+country_id, 'Reject Quantity', 'width=510px,height=350px,center=1,resize=0,scrolling=0','../');
}
	
/*function disable_order( val )
{
	$('#txt_order_no').val('');
	if(val==5)
	{
		$('#Order_td').html('Style Ref.');
	}
	else
	{
		$('#Order_td').html('Order No');
	}
}*/
	
	
function progress_comment_popup(po_id,template_id,tna_process_type)
{
	var data="action=update_tna_progress_comment"+
							'&po_id='+"'"+po_id+"'"+
							'&template_id='+"'"+template_id+"'"+
							'&tna_process_type='+"'"+tna_process_type+"'"+
							'&permission='+"'"+permission+"'";	
							
	http.open("POST","requires/order_wise_production_report_format2_controller.php",true);
	http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	http.send(data);
	http.onreadystatechange = generate_progress_comment_reponse;	
}

function generate_progress_comment_reponse()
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

function openmypage_style()
	{
		if( form_validation('cbo_company_name','Company Name')==false )
		{
			return;
		}
		var company = $("#cbo_company_name").val();	
		var buyer = $("#cbo_buyer_name").val();
		var job_year = $("#cbo_job_year").val();
		var txt_style_ref_no = $("#txt_style_ref_no").val();
		var txt_style_ref_id = $("#txt_style_ref_id").val();
		var txt_style_ref = $("#txt_style_ref").val();
		var page_link='requires/order_wise_production_report_format2_controller.php?action=style_refarence_surch&company='+company+'&buyer='+buyer+'&job_year='+job_year+'&txt_style_ref_no='+txt_style_ref_no+'&txt_style_ref_id='+txt_style_ref_id+'&txt_style_ref='+txt_style_ref;
		var title="Search Item Popup";
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=420px,height=370px,center=1,resize=0,scrolling=0','../')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0];
			var style_id=this.contentDoc.getElementById("txt_selected_id").value; // product ID
			var style_des=this.contentDoc.getElementById("txt_selected").value; // product Description
			var style_no=this.contentDoc.getElementById("txt_selected_no").value; // product Description
			//alert(style_no);
			$("#txt_style_ref").val(style_des);
			$("#txt_style_ref_id").val(style_id); 
			$("#txt_style_ref_no").val(style_no); 
		}
	}
	
	function openall_order()
	{
		if( form_validation('cbo_company_name','Company Name')==false )
		{
			return;
		}
		var company = $("#cbo_company_name").val();	
		var buyer = $("#cbo_buyer_name").val();	
		var job_year = $("#cbo_job_year").val();
		var txt_style_ref_id = $("#txt_style_ref_id").val();
		var txt_order_id_no = $("#txt_order_id_no").val();
		var txt_order_id = $("#txt_order_id").val();
		var txt_order = $("#txt_order").val();
		var page_link='requires/order_wise_production_report_format2_controller.php?action=order_surch&company='+company+'&buyer='+buyer+'&job_year='+job_year+'&txt_style_ref_id='+txt_style_ref_id+'&txt_order_id_no='+txt_order_id_no+'&txt_order_id='+txt_order_id+'&txt_order='+txt_order;  
		var title="Search Item Popup";
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=520px,height=370px,center=1,resize=0,scrolling=0','../')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]; 
			var style_id=this.contentDoc.getElementById("txt_selected_id").value; // product ID
			var style_des=this.contentDoc.getElementById("txt_selected").value; // product Description
			var style_des_no=this.contentDoc.getElementById("txt_selected_no").value; // product Description
			//alert(style_des_no);
			$("#txt_order").val(style_des);
			$("#txt_order_id").val(style_id); 
			$("#txt_order_id_no").val(style_des_no);
		}
	}
</script>

</head>
 
<body onLoad="set_hotkey();">

<form id="dateWiseProductionReport_1">
    <div style="width:100%;" align="center">    
    
        <? echo load_freeze_divs ("../../",'');  ?>
         
         <h3 style="width:1250px; margin-top:20px;" align="left" id="accordion_h1" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel', '')"> -Search Panel</h3> 
         <div id="content_search_panel" >      
         <fieldset style="width:1250px;">
             <table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
               <thead>                    
                        <th class="must_entry_caption">Company Name</th>
                        <th>Buyer Name</th>
                        <th>Location</th>
                        <th style="display:none;">Floor</th>
                        <th>Year</th>
                        <th >Job No</th>
                        <th id="Order_td">Order No</th>
                        <th style="display:none;">Gmts. Nature</th>
                        <th>Shipment Date</th>
                        <th>Shiping Status</th>
                        <th><input type="reset" id="reset_btn" class="formbutton" style="width:70px" value="Reset" onClick="reset_form('dateWiseProductionReport_1','report_container*report_container2','','','')" /></th>
                 </thead>
                <tbody>
                <tr class="general">
                    <td> 
                        <?
                            echo create_drop_down( "cbo_company_name", 130, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down( 'requires/order_wise_production_report_format2_controller',this.value, 'load_drop_down_buyer', 'buyer_td' );load_drop_down( 'requires/order_wise_production_report_format2_controller', this.value, 'load_drop_down_location', 'location_td' );" );
                        ?>
                    </td>
                    <td id="buyer_td">
                        <? 
                            echo create_drop_down( "cbo_buyer_name", 120, $blank_array,"", 1, "-- Select Buyer --", $selected, "",1,"" );
                        ?>
                    </td>
                    <td id="location_td">
                    	<? 
                            echo create_drop_down( "cbo_location", 120, $blank_array,"", 1, "-- Select --", $selected, "",1,"" );
                        ?>
                    </td>
                    <td id="floor_td" style="display:none;">
                    	<? 
                            echo create_drop_down( "cbo_floor", 110, $blank_array,"", 1, "-- Select --", $selected, "",1,"" );
                        ?>
                    </td>
                    <td align="center">
					<?
                        $year_current=date("Y");
                        echo create_drop_down( "cbo_job_year", 60, $year,"", 1, "All",$year_current);
                    ?>
                    </td>
                   
                    <td>
                        <input style="width:100px;"  name="txt_style_ref" id="txt_style_ref"  ondblclick="openmypage_style()"  class="text_boxes" placeholder="Browse or Write"   />   
                        <input type="hidden" name="txt_style_ref_id" id="txt_style_ref_id"/>    <input type="hidden" name="txt_style_ref_no" id="txt_style_ref_no"/>
                    </td>
                    <td>
                        <input style="width:100px;"  name="txt_order" id="txt_order"  ondblclick="openall_order()"  class="text_boxes" placeholder="Browse or Write"   />   
                        <input type="hidden" name="txt_order_id" id="txt_order_id"/> <input type="hidden" name="txt_order_id_no" id="txt_order_id_no"/>
                    </td> 
                    <td style="display:none;">
                    	<? 
                            $arr = array(1=>"ALL",2=>"Woven",3=>"Knit");
							echo create_drop_down( "cbo_garments_nature", 70, $arr,"", 0, "-- Select --", $selected, "",0,"" );
                        ?>
                    </td>   
                    <td><input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:50px" placeholder="From Date" >&nbsp; To
                    <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:50px"  placeholder="To Date"  ></td>
                    <td>
					<?
                   		echo create_drop_down( "shipping_status", 110, $shipment_status,"", 0, "", 1, "",0,'0,1,2,3','','','','' );	
                    ?>
                    </td>
                    <td>
                        <input type="button" id="show_button" class="formbutton" style="width:80px; display:none;" value="Order Wise" onClick="fn_report_generated(0)"/>
                        <input type="button" id="show_button1" class="formbutton" style="width:90px; display:none;" value="Country Wise" onClick="fn_report_generated(1)" />
                        <input type="button" id="show_button2" class="formbutton" style="width:80px" value="Color Wise" onClick="fn_report_generated(2)" />
                    </td>
                </tr>
                </tbody>
            </table>
            <table>
            	<tr>
                	<td>
 						<? echo load_month_buttons(1); ?>
                   	</td>
                </tr>
            </table> 
            <br />
        </fieldset>
    </div>
    </div>
        
    <div id="report_container" align="center"></div>
    <div id="report_container2" align="left"></div>
 </form>    
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
<script>
$('#cbo_location').val(0);
</script>
<!--<script class="include" type="text/javascript" src="../../js/chart/logic_chart.js"></script>-->
</html>
