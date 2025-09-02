<?
/*-------------------------------------------- Comments
Version                  :   V1
Purpose			         : 	This form will create  Monthly Capacity and order qty Report
Functionality	         :	
JS Functions	         :
Created by		         :	Saidul Islam 
Creation date 	         :  29 June,2015
Requirment Client        : 
Requirment By            : 
Requirment type          : 
Requirment               : 
Affected page            : 
Affected Code            :                   
DB Script                : 
Updated by 		         : 		
Update date		         : 	   
QC Performed BY	         :		
QC Date			         :	
Comments		         : From this version oracle conversion is start 
						   Update According to sujon vai requirment issue id 3793
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
//echo load_html_head_contents("Order Info","../../../", 1, 1, $unicode);
echo load_html_head_contents("Graph", "../../../", "", $popup, 1);
?>	
<!--For Graph start-------------------- -->
<script type="text/javascript">

function hs_chart(gtype,cData,dataTitle){
	var cData=eval(cData);
    $('#container'+gtype).highcharts({
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie',
			animation:true,
			borderColor: "#4572A7"
        },
        title: {
            text: 'Chart for '+dataTitle,
			style: {
				 fontSize: '16px',
				 fontWeight: 'bold'
			  }
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>',
			backgroundColor: 'rgba(219,219,216,0.8)',
			borderWidth:2
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                    style: {
                        color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                    }
                }
            }
        },
        series: [{
            name: dataTitle,
            colorByPoint: true,
				data: cData
        		}]
    });
	
	
	
}




</script>

<script src="../../../ext_resource/hschart/hschart.js"></script>

<!--For Graph end-------------------- -->

<script>
var permission='<? echo $permission; ?>';

 
 function fn_report_generated()
	{
		if(form_validation('cbo_company_name*cbo_year_name*cbo_month*cbo_end_year_name*cbo_month_end','Company Name*Start Year*Start Month*End Year*End Month')==false)
		{
			return;
		}
		else
		{	
			var data="action=report_generate"+get_submitted_data_string('cbo_company_name*cbo_year_name*cbo_month*cbo_month_end*cbo_end_year_name',"../../../");
			freeze_window(3);
			http.open("POST","requires/monthly_buyer_wise_order_summary_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fn_report_generated_reponse;
		}
	}
		
	function fn_report_generated_reponse()
	{
		if(http.readyState == 4) 
		{
			var reponse=trim(http.responseText).split("####");
			var tot_rows=reponse[2];
			$('#report_container2').html(reponse[0]);
	 		
			
		document.getElementById('report_container').innerHTML='<a href="requires/'+reponse[1]+'" style="text-decoration:none"><input type="button" value="Excel Preview" name="excel" id="excel" class="formbutton" style="width:100px"/></a>'+'&nbsp;&nbsp;&nbsp;<input type="button" onclick="new_window()" value="HTML Preview" name="Print" class="formbutton" style="width:100px"/>';
			
			
			show_msg('3');
			release_freezing();
		}
	}
	
	
function new_window()
{
	//document.getElementById('scroll_body').style.overflow='auto';
	//document.getElementById('scroll_body').style.maxHeight='none'; 
	//$("#table_body tr:first").hide();
	//$("#table_body1 tr:first").hide();
	var w = window.open("Surprise", "#");
	var d = w.document.open();
	d.write('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
'<html><head><title></title><link rel="stylesheet" href="../../css/style_common.css" type="text/css"/></head><body>'+document.getElementById('report_container2').innerHTML+'</body</html>'); 
	d.close();
	
	//document.getElementById('scroll_body').style.overflowY='scroll';
	//document.getElementById('scroll_body').style.maxHeight='300px';
	//$("#table_body tr:first").show();
}	 
 
	
	
	
</script>




</head>
<body onLoad="set_hotkey()">
    <div style="width:100%;" align="center">
		<? echo load_freeze_divs ("../../../");  ?>
        <h3 align="left" id="accordion_h1" class="accordion_h" style="width:850px;" onClick="accordion_menu( this.id,'content_search_panel', '')"> -Search Panel</h3>
        <div id="content_search_panel" > 
            <form id="monthly_capacity_order_qnty" name="monthly_capacity_order_qnty">
                <div style="width:850px">
                    <fieldset>  
                    <legend>Monthly Capacity Allocation</legend>
                        <table cellpadding="0" cellspacing="2" width="800" class="rpt_table" border="1" rules="all">
                          <thead>  
                            <tr>
                                <th width="200">Company</th>
                                <th width="120">Start Year</th>
                                <th width="120">Start Month</th>
                                <th width="120">End Year</th>
                                <th width="120">End Month</th>
                                <th><input type="reset" name="reset" id="reset" value="Reset" class="formbutton" style="width:80px" onClick="reset_form('monthly_capacity_order_qnty','report_container*report_container2','','','');" /></th>
                            </tr>
                            <tr>
                                <td align="center">
                                <? 
                                echo create_drop_down( "cbo_company_name", 180, "select id,company_name from lib_company where status_active=1 and is_deleted=0 order by company_name","id,company_name", 1, "-- Select Company --", $selected,"" );
                                ?>
                                </td>
                                <td align="center">
                                <? 
                                echo create_drop_down( "cbo_year_name", 100,$year,"id,year", 1, "-- Select Year --", date('Y'),"" );
                                ?>
                                </td>
                                <td align="center">
                                <?
                                echo create_drop_down( "cbo_month", 100,$months,"", 1, "-- Select --", "","" );
                                ?>
                                </td>
                                <td align="center">
                                <? 
                                echo create_drop_down( "cbo_end_year_name", 100,$year,"id,year", 1, "-- Select Year --", date('Y'),"" );
                                ?>
                                </td>
                                <td align="center">
                                <?
                                echo create_drop_down( "cbo_month_end", 100,$months,"", 1, "-- Select --", "","" );
                                ?>
                                </td>
                                <td align="center">
                                <input type="button" name="search" id="search" value="Show" onClick="fn_report_generated()" style="width:80px" class="formbutton" />
                                </td>
                            </tr>
                           </thead>
                        </table>
                    </fieldset>
                </div>
            </form>
        </div>
        <div id="report_container" align="center"></div>
        <div id="report_container2"></div>
    </div>
</body>

<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>