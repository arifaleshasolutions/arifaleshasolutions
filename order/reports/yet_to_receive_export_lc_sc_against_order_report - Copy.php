<?
/*-------------------------------------------- Comments -----------------------
Purpose			: 	This Form Will Create Yet to Receive Export LC/SC against order Report.
Functionality	:	
JS Functions	:
Created by		:	REZA 
Creation date 	: 	18-08-2015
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
echo load_html_head_contents("Yet to Receive Export LC/SC against order", "../../", 1, 1,$unicode,'','');
?>	

<script>

if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  

var permission = '<? echo $permission; ?>';

function fn_report_generated(shiping_status)
{
	if (form_validation('cbo_company_name','Plsease Select Comapny')==false)//*txt_date_from*txt_date_to*Please Select From Date*Please Select To Date
	{
		return;
	}
	else
	{
		eval(get_submitted_variables('cbo_company_name*cbo_buyer_name*txt_date_from*txt_date_to'));
		
		var data="action=report_generate&shipingStatus="+shiping_status+get_submitted_data_string('cbo_company_name*cbo_buyer_name*cbo_team_name*cbo_team_member*txt_job_no*cbo_year*txt_order_no*txt_style*txt_date_from*txt_date_to',"../");
		freeze_window(3);
		http.open("POST","requires/yet_to_receive_export_lc_sc_against_order_report_controller.php",true);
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
		$('#report_container2').html(reponse[0]);
			document.getElementById('report_container1').innerHTML='<a href="requires/'+reponse[1]+'" style="text-decoration:none"><input type="button" value="Excel Preview" name="excel" id="excel" class="formbutton" style="width:100px"/></a>&nbsp;&nbsp;';/*<input type="button" onclick="new_window('+tot_rows+')" value="Print Preview" name="Print" class="formbutton" style="width:100px"/>*/
 		
		 var tableFilters = 
		 {
			/*col_0: "none",			
			col_1: "none",
			display_all_text: " -- All --",
			col_12: "select",
			col_13: "select",
			display_all_text: " -- All --",*/
			
				col_operation:{
					id: ["tot_qty","tot_val","tot_sf"],
					col: [6,7,10],
					operation: ["sum","sum","sum"],
					write_method: ["innerHTML","innerHTML","innerHTML"]
				}
			
			
  			 
		}							
		setFilterGrid("tbl_details",-1,tableFilters);	
		
		show_msg('3');
		release_freezing();
		
 	}
}






function show_comment_info(job_no)
	{
		if(job_no)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'po_comments.php?job_no='+job_no, 'Comment Details', 'width=500px,height=300px,center=1,resize=0,scrolling=0',' ../')	
		}	
	}

function new_window(type)
	{
		var report_div='';
		var scroll_div='';
		if(type==1)
		{
			report_div="print_report_samp";
			//scroll_div='scroll_body';
		}
		else if(type==2)
		{ 
			report_div="print_report_pp";
			//scroll_div='scroll_body2';
		}
 		
 		//document.getElementById(scroll_div).style.overflow="auto";
		//document.getElementById(scroll_div).style.maxHeight="none";

		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../css/style_common.css" type="text/css" media="print" /><title></title></head><body>'+document.getElementById(report_div).innerHTML+'</body</html>');
		d.close();
		
		//document.getElementById(scroll_div).style.overflowY="scroll";
		//document.getElementById(scroll_div).style.maxHeight="380px";
	}	
	
	
	function change_color(v_id,e_color)
	{
		if (document.getElementById(v_id).bgColor=="#33CC00")
		{
			document.getElementById(v_id).bgColor=e_color;
		}
		else
		{
			document.getElementById(v_id).bgColor="#33CC00";
		}
	}
	
	 
</script>

</head>
 
<body onLoad="set_hotkey();">
<form id="sample_approval_rpt">
    <div style="width:100%;" align="center">
        <? echo load_freeze_divs ("../../",$permission);  ?>
       
         <fieldset style="width:1200px;">
        	<legend>Search Panel</legend>
            <table class="rpt_table" width="1180px" cellpadding="0" cellspacing="0" align="center">
               <thead>                    
                    <th>Company Name</th>
                    <th>Buyer Name</th>
                    <th>Team</th>
                    <th>Team Member</th>
                    <th>Job No</th>
                    <th>Year</th>
                     <th>Order No</th>
                    <th>Style No</th>
                    <th>Shipment Date</th>
                    <th><input type="reset" id="reset_btn" class="formbutton" style="width:80px" value="Reset" /></th>
                 </thead>
                <tbody>
                <tr class="general">
                    <td> 
                        <?
                            echo create_drop_down( "cbo_company_name", 140, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down( 'requires/yet_to_receive_export_lc_sc_against_order_report_controller',this.value, 'load_drop_down_buyer', 'buyer_td');" );
                        ?>
                    </td>
                    <td id="buyer_td">
                        <? 
                            echo create_drop_down( "cbo_buyer_name", 140, $blank_array,"", 1, "-- Select Buyer --", $selected, "",1,"" );
                        ?>
                    </td> 
                     <td>
                             <?
                                    echo create_drop_down( "cbo_team_name", 110, "select id,team_name from lib_marketing_team  where status_active =1 and is_deleted=0  order by team_name","id,team_name", 1, "-- Select Team --", $selected, " load_drop_down( 'requires/yet_to_receive_export_lc_sc_against_order_report_controller', this.value, 'load_drop_down_team_member', 'team_td' )" );
                              ?>
                         </td>
                         <td id="team_td">
							 <? 
                                echo create_drop_down( "cbo_team_member", 120, $blank_array,"", 1, "- Select Team Member- ", $selected, "" );
                             ?>	
                         </td>
                         <td>
                           <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:80px"  placeholder="Job prifix No" >
                          </td>
                          <td>
                              <? 
                                echo create_drop_down( "cbo_year", 60, $year,"", 1, "- Select- ",  date("Y",time()), "" );
                             ?>	
                          
                          </td>
                           <td>
                           <input type="text" name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:90px"  placeholder="Write" >
                          </td>
                          <td>
                           <input type="text" name="txt_style" id="txt_style" class="text_boxes" style="width:90px"   placeholder="Write">
                          </td>
                    <td><input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:60px" placeholder="From Date" >&nbsp; To
                    <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:60px"  placeholder="To Date"  ></td>
                    <td>
                        <input type="button" id="show_button" class="formbutton" style="width:80px" value="Show" onClick="fn_report_generated(0)" />
                    </td>
                </tr>
                </tbody>
            </table>
            <table>
            	<tr>
                	<td>
 						<? echo load_month_buttons(1);  ?>
                   	</td>
                </tr>
            </table> 
            <br />
        </fieldset>
    </div>
    
    <div id="report_container1" align="center"></div>
    <div id="report_container2" align="center"></div>
 </form>    
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
