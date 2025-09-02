<?
/*-------------------------------------------- Comments -----------------------
Purpose			: 	This Form Will Procurement Progress Report.
Functionality	:	
JS Functions	:
Created by		:	Jahid
Creation date 	: 	23-12-2013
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
echo load_html_head_contents("Procurement Progress Report", "../../", 1, 1,'','','');
?>	

<script>

 	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php"; 
	var permission = '<? echo $permission; ?>';
	
	var tableFilters = 
	 {
		col_50: "none",
		col_operation: {
		id: ["value_total_grs_value","value_total_discount_value","value_total_bonous_value","value_total_claim_value","value_total_commission_value","value_total_net_invo_value","total_invoice_qty","total_carton_qty"],
	   col: [11,12,13,14,15,16,20,21],
	   operation: ["sum","sum","sum","sum","sum","sum","sum","sum"],
	   write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
	 } 
 
	
function generate_report()
	{
		if($('#txt_req_no').val()!="" || $('#txt_wo_no').val()!="")
		{
			if(form_validation('cbo_company_name','Company Name')==false)
			{
				return;
			}
		}
		else
		{
			if(form_validation('cbo_company_name*txt_date_from*txt_date_to','Company Name*Date*Date')==false)
			{
				return;
			}
		}
		var report_title=$( "div.form_caption" ).html();	
		var data="action=report_generate"+get_submitted_data_string("cbo_company_name*cbo_location*cbo_item_category_id*txt_req_no*cbo_job_year*txt_wo_no*txt_date_from*txt_date_to","../../")+'&report_title='+report_title;
		freeze_window(3);
		http.open("POST","requires/procurement_progress_report_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fn_report_generated_reponse;
	}
	
	function fn_report_generated_reponse()
	{
		if(http.readyState == 4) 
		{
			var response=trim(http.responseText);
			//alert(http.responseText);
			$('#report_container2').html(response);
			document.getElementById('report_container').innerHTML=report_convert_button('../../');
			//append_report_checkbox('table_header_1',1);
			setFilterGrid("table_body",-1);
			setFilterGrid("table_body2",-1);
			show_msg('3');
			release_freezing();
		}
	}
	
	function openmypage(po_id,k)
		{
			page_link='requires/procurement_progress_report_controller.php?action=po_id_details'+'&po_id='+po_id+'&k='+k;;
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',page_link,'PO Info', 'width=480px,height=350px,center=1,resize=0,scrolling=0','../');
			emailwindow.onclose=function()
			{
				//alert("Jahid");
			}
		}
		
</script>
</head>
<body onLoad="set_hotkey();">
    <div style="width:100%;" align="center">
    <? echo load_freeze_divs ("../../",''); ?>
    <form id="frm_procureument_rpt" name="frm_procureument_rpt">
    <div style="width:1020px;">
    <h3 align="left" id="accordion_h1" style="width:1020px" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel', '')"> -Search Panel</h3> 
    <div id="content_search_panel"> 
    <fieldset style="width:1020px;">
    <table width="1000" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center">
                <table class="rpt_table" cellspacing="0" cellpadding="0" width="1020">
                <thead>
                    <th width="140" class="must_entry_caption">Company</th>
                    <th width="140">Location</th>
                    <th width="130">Item Category</th>
                    <th width="100">Reqsn No</th>
                    <th width="80">Year</th>
                    <th width="100">WO No</th>
                    <th width="90" class="must_entry_caption">Date From</th>
                    <th width="90" class="must_entry_caption">Date To</th>
                    <th ><input type="reset" name="res" id="res" value="Reset" style="width:70px" class="formbutton" onClick="reset_form('frm_lc_salse_contact','report_container*report_container2','','','')" /></th>
                </thead>
                <tbody>
                    <tr >
                        <td align="center">
						<?
                        	echo create_drop_down( "cbo_company_name", 140, "select comp.id, comp.company_name from lib_company comp where comp.status_active =1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "" );
                        ?>
                        </td>
                        <td  align="center">
						<? 
                        	echo create_drop_down( "cbo_location", 140, "select id,location_name from lib_location","id,location_name", 1, "-- Select Location --", $selected,"",0,"" );
                        ?>
                        </td>
                        <td  align="center">
						<? 
                        	echo create_drop_down( "cbo_item_category_id", 130,$item_category,"", 1, "-- Select --", $selected, "","","","","","1,2,3,12,13,14,24,25");
                        ?>
                 		</td>
                        <td align="center"><input type="text" id="txt_req_no" name="txt_req_no" style="width:90px;" class="text_boxes" ></td>
                        <td align="center">
                        <?
							$year_current=date("Y");
							echo create_drop_down( "cbo_job_year", 70, $year,"", 1, "-Select-",$year_current);
						?>
                        </td>
                        <td align="center"><input type="text" id="txt_wo_no" name="txt_wo_no" style="width:90px;" class="text_boxes" ></td>
                        <td align="center"><input name="txt_date_from" id="txt_date_from" class="datepicker"  style="width:80px"></td>
                        <td align="center"><input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:80px"></td>
                        <td align="center"><input type="button" name="search" id="search" value="Show" onClick="generate_report()" style="width:70px" class="formbutton" /></td>
                    </tr>
                </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="15" align="center" valign="bottom"><? echo load_month_buttons(1);  ?></td>
        </tr>
    </table>
    </fieldset>
    </div>
    </div>
    <div id="report_container" align="center"></div>
    <div id="report_container2"></div>
    </form>
    </div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script> 
</html>