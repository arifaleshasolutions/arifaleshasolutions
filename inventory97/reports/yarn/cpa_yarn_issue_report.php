<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create CPA Yarn Issue Report
				
Functionality	:	
JS Functions	:
Created by		:	Jahid
Creation date 	: 	27-05-2015
Updated by 		: 		
Update date		: 		   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("CPA Yarn Issue Report","../../../", 1, 1, $unicode,1,1); 

?>	

<script>
var permission='<? echo $permission; ?>';
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php";

function generate_report()
{
	if( form_validation('cbo_company_name*txt_date_from*txt_date_to','Company Name*From Date*To Date')==false )
	{
		return;
	}
	
	/*var zero_val='';
	var r=confirm("Press \"OK\" to open without Rate & value column\nPress \"Cancel\"  to open with Rate & value column");
	if (r==true)
	{
		zero_val="1";
	}
	else
	{
		zero_val="0";
	} */
	
	var report_title=$( "div.form_caption" ).html();
	var data="action=report_generate"+get_submitted_data_string('cbo_company_name*cbo_buyer_name*txt_cpa_booking_no*txt_date_from*txt_date_to',"../../../")+'&report_title='+report_title;//*txt_job_no +"&zero_val="+zero_val
	//alert (data);return;
	freeze_window(3);
	http.open("POST","requires/cpa_yarn_issue_report_controller.php",true);
	http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	http.send(data);
	http.onreadystatechange = generate_report_reponse;  
}

function generate_report_reponse()
{	
	if(http.readyState == 4) 
	{	 
 		var reponse=trim(http.responseText).split("####");
		$("#report_container2").html(reponse[0]);  
		document.getElementById('report_container').innerHTML='<a href="requires/'+reponse[1]+'" style="text-decoration:none"><input type="button" value="Excel Preview" name="excel" id="excel" class="formbutton" style="width:100px"/></a>&nbsp;&nbsp;<input type="button" onclick="new_window()" value="Print Preview" name="Print" class="formbutton" style="width:100px"/>';
		setFilterGrid('tbl_body',-1);
		setFilterGrid('tbl_body2',-1);
		
		show_msg('3');
		release_freezing();
	}
} 
 

function new_window()
{
	document.getElementById('scroll_body').style.overflow="auto";
	document.getElementById('scroll_body').style.maxHeight="none";
	document.getElementById('scroll_body2').style.overflow="auto";
	document.getElementById('scroll_body2').style.maxHeight="none";
	
	$('#tbl_body tr:first').hide();
	$('#tbl_body2 tr:first').hide();
	
	var w = window.open("Surprise", "#");
	var d = w.document.open();
	d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
'<html><head><title></title><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" /></head><body>'+document.getElementById('report_container2').innerHTML+'</body</html>');
	d.close(); 

	document.getElementById('scroll_body').style.overflowY="scroll";
	document.getElementById('scroll_body').style.maxHeight="280px";
	document.getElementById('scroll_body2').style.overflowY="scroll";
	document.getElementById('scroll_body2').style.maxHeight="280px";
	
	$('#tbl_body tr:first').show();
	$('#tbl_body2 tr:first').show();
}


</script>
</head>

<body onLoad="set_hotkey()">
<div style="width:100%;" align="center">
	<? echo load_freeze_divs ("../../../",$permission); ?><br />    		 
    <form name="dailyYarnIssueReport_1" id="dailyYarnIssueReport_1" autocomplete="off" > 
    <h3 style="width:920px; margin-top:10px;" align="left" id="accordion_h1" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel', '')"> -Search Panel</h3> 
        <div style="width:920px;" id="content_search_panel">
            <fieldset style="width:920px;">
                <table class="rpt_table" width="900" cellpadding="0" cellspacing="0" border="1" rules="all">
                    <thead>
                        <tr> 	 	
                            <th width="200" class="must_entry_caption">Company</th>                                
                            <th width="200">Buyer</th>
                            <th width="150">CPA No</th>
                            <th class="must_entry_caption" width="250">Issue Date</th>
                            <th ><input type="reset" name="res" id="res" value="Reset" style="width:70px" class="formbutton" onClick="reset_form('dailyYarnIssueReport_1','report_container*report_container2','','','','');" /></th>
                        </tr>
                    </thead>
                    <tr align="center">
                        <td>
                            <? 
                               echo create_drop_down( "cbo_company_name", 180, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down( 'requires/cpa_yarn_issue_report_controller',this.value, 'load_drop_down_buyer', 'buyer_td' );" );
                            ?>                            
                        </td>
                        <td id="buyer_td" align="center"> 
                            <?
                                echo create_drop_down( "cbo_buyer_name", 180, $blank_array,"", 1, "--Select--", 0, "",0 );
                            ?>
                        </td>
                        <td align="center"><input type="text" id="txt_cpa_booking_no" name="txt_cpa_booking_no" class="text_boxes" style="width:120px" value="" /></td>
                        <td align="center">
                             <input type="text" name="txt_date_from" id="txt_date_from" value="" class="datepicker" style="width:70px" placeholder="From Date" readonly/>
                             To
                             <input type="text" name="txt_date_to" id="txt_date_to" value="" class="datepicker" style="width:70px" placeholder="To Date" readonly/>
                        </td>
                        <td>
                            <input type="button" name="search" id="search" value="Show" onClick="generate_report()" style="width:70px" class="formbutton" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" align="center" width="95%"><? echo load_month_buttons(1); ?></td>
                    </tr>
                </table> 
            </fieldset> 
        </div>
            <div id="report_container" align="center"></div>
            <div id="report_container2"></div>   
    </form>    
</div>    
</body>  
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script> 
</html>
