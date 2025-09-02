<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create income statement
Functionality	:	
JS Functions	:
Created by		:	CTO 
Creation date 	: 	06.03.2013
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
echo load_html_head_contents("Income Statement", "../../", 1, 1,$unicode,'','');


?>	
<script>

if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php"; 
var permission='<? echo $permission; ?>';

function check(row) 
{	
	if ($('#chk_ac_code_show_'+row).is(":checked"))
	{
		//$('#chk_ac_code_show_'+row).val(1);
		$('.content_'+row).show("fast");

	}
	else 
	{ 
		//$('#chk_ac_code_show_'+row).val(0);
		$('.content_'+row).hide("fast");
	}

}


$(function() {
		$(".datepicker").datepicker({
			dateFormat: 'dd-mm-yy',
			changeMonth: true,
			changeYear: true
		});
		
		jQuery('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\-.]/g,'');
		
		});
		
});

function set_date_range(mon)
	{
		 $('.month_button_selected').removeClass('month_button_selected').addClass('month_button');
			 id_id=mon.replace("0","");
			 $('#btn_'+id_id).removeClass('month_button').addClass('month_button_selected');
			 
		var currentTime = new Date();
		var month = currentTime.getMonth() + 1;
		var day = currentTime.getDate();
		var year = document.getElementById('cbo_year').value;//currentTime.getFullYear();
		
		var start_date="01" + "-" + mon  + "-" + year;
		var to_date=daysInMonth(mon,year) + "-" + mon  + "-" + year;
		
		//document.getElementById('from_date').value=start_date;
		document.getElementById('to_date').value=to_date;
		 
	}
function daysInMonth(month,year) 
   	{
    	return new Date(year, month, 0).getDate();
	}

function generate_report(div,report_div)
	{
		document.getElementById(div).innerHTML="";
		var cbo_company=document.getElementById('cbo_company').value;
		var to_date=document.getElementById('to_date').value;
		var chk_is_monthly=document.getElementById('chk_is_monthly').value;
		var cbo_year=document.getElementById('cbo_year').value;
		
		var data=cbo_company+"_"+to_date+"_"+chk_is_monthly+"_"+cbo_year;
		
		if (window.XMLHttpRequest)
		{
			xmlhttp=new XMLHttpRequest();
		}
		else
		{
			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		}
		if (cbo_company==0)
		{
			$("#messagebox").removeClass().addClass('messagebox').text('Please Select a Company....').fadeIn(1000);
			return false; 
		}
		
		$("#messagebox").removeClass().addClass('messagebox').text('Generating Report....').fadeIn(1000);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status==200)
			{
				var data_split=(xmlhttp.responseText).split('####');
				var link_data=data_split[1];
				document.getElementById(report_div).innerHTML='<input type="button" onclick="new_window()" value="Print Preview" name="Print" class="formbutton" style="width:100px;"/>';
				document.getElementById(div).innerHTML=data_split[0];
				$("#messagebox").fadeTo(200,0.1,function()
				{ 
					 $(this).html('Report Generated Successfully...').addClass('messageboxerror').fadeTo(900,1);
				});
				
			}
		}
		xmlhttp.open("GET","includes/generate_report_income_statement.php?data="+data+"&type=profit_loss",true);
		xmlhttp.send();
	}
	
function new_window()
	{
		document.getElementById('table_body').style.overflow="auto";
		document.getElementById('table_body').style.maxHeight="none";
	 	var w = window.open("Surprise", "#");
		var d = w.document.open();
		
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
'<html><head><link rel="stylesheet" href="../../css/style_common.css" type="text/css" /><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
		d.close();
		document.getElementById('table_body').style.overflow="scroll";
		document.getElementById('table_body').style.height="380px;";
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
function is_monthly() 
{	
	if ($('#chk_is_monthly').is(":checked"))
	{
		$('#chk_is_monthly').val(1);
	}
	else 
	{ 
		$('#chk_is_monthly').val(0);
	}
}

</script>
<body onLoad="set_hotkey()">
<div align="center" style="width:100%;">
	<? echo load_freeze_divs ("../../",$permission);  ?>

<form name="income_statement_1" id="income_statement_1" autocomplete="off">
<table width="100%" cellpadding="0" cellspacing="0">
	<tr align="center">
    	<td>
           <table class="rpt_table" rules="all" width="600">
           <thead>
               <th>Company</th>
               <th>For the Year End Date</th>
               <th><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
            </thead>
             <tr class="general">
                        	<td width="200">
                                <select name="cbo_company" id="cbo_company" class="combo_boxes" style="width:95%"  tabindex="1">
                                    <? if($company_cond=="")
                                       { 
                                        ?>
                                    <option value="0">-- Select Company Name --</option>
                                    <?php
                                       }
                                    $company_sql = mysql_db_query( $DB, "select company_name, id from lib_company where is_deleted=0 and status_active = 1 $company_cond order by company_name");
                                    while( $r_company = mysql_fetch_array( $company_sql ) ) {
                                    ?>
                                    <option value=<?php echo $r_company["id"]; if( $cbo_beneficiary_name1 == $r_company["id"] ) { ?> selected <?php }?>><?php echo "$r_company[company_name]"; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td width="150"><input type="date" id="to_date" name="to_date" class="datepicker"  style="width:95%" value="<? echo date('d-m-Y');?>"/></td> 
                            
                            <td width="100"><input type="button" name="show" id="show" onclick="generate_report('report_container','data_panel');" class="formbutton" style="width:80px" value="Show" /></td>       
                             <td width=""><label for="chk_is_monthly"><input type="checkbox" id="chk_is_monthly" name="chk_is_monthly" value="0" onclick="is_monthly()" />Monthly</label></td>                 
                        </tr>
            </table>
             <table width="1030">
                        <tr>
                            <td colspan="8" align="center" height="30" valign="bottom">
                                 <?
                                    $c_year= date("Y");
                                    $p_year=$c_year-15;
                                
                                
                                ?>
                                <select name="cbo_year" id="cbo_year"  style="width:80px" class="combo_boxes">
                                 
                                    <?php
                                     
                                    $company_sql = mysql_query("select name, id,is_locked from ac_year where is_deleted=0 and status_active = 1 order by name");
                                    while( $r_company = mysql_fetch_array( $company_sql ) ) {
                                    ?>
                                    <option value=<?php echo $r_company['name'];?> <? if($r_company[is_locked]==1){?> selected="selected"<? }?>><?php echo $r_company[name]; ?></option>
                                    <?php } ?>
                                   
                                </select>
                                
                                <input type="button" name="btn_1" onclick="set_date_range('01')" id="btn_1" value="Jan" class="month_button" />
                                <input type="button" name="btn_2" onclick="set_date_range('02')" id="btn_2" value="Feb" class="month_button" />
                                <input type="button" name="btn_3" onclick="set_date_range('03')" id="btn_3" value="Mar" class="month_button" />
                                <input type="button" name="btn_4" onclick="set_date_range('04')" id="btn_4" value="Apr" class="month_button" />
                                <input type="button" name="btn_5" onclick="set_date_range('05')" id="btn_5" value="May" class="month_button" />
                                <input type="button" name="btn_6" onclick="set_date_range('06')" id="btn_6" value="Jun" class="month_button" />
                                <input type="button" name="btn_7" onclick="set_date_range('07')" id="btn_7" value="Jul" class="month_button" />
                                <input type="button" name="btn_8" onclick="set_date_range('08')" id="btn_8" value="Aug" class="month_button" />
                                <input type="button" name="btn_9" onclick="set_date_range('09')" id="btn_09" value="Sep" class="month_button" />
                                <input type="button" name="btn_10" onclick="set_date_range('10')" id="btn_10" value="Oct" class="month_button" />
                                <input type="button" name="btn_11" onclick="set_date_range('11')" id="btn_11" value="Nov" class="month_button" />
                                <input type="button" name="btn_12" onclick="set_date_range('12')" id="btn_12" value="Dec" class="month_button" />
                            </td>
                   		 </tr>
                     </table>
                 </td>
             </tr>
         </table>
     </fieldset>
      <fieldset style="width:100%" >
            <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td  height="10" id="data_panel" align="left"></td>
                </tr>
                <tr>
                    <td  id="report_container"  align="center"></td>
                </tr>
            </table>
        </fieldset>
        </td>
    </tr>
</table> 	
</form>
 
</div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>











































































































































































































































































































































































































































































































