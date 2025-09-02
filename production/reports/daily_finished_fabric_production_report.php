<?
/*-------------------------------------------- Comments
Purpose			: 	This form will Create Daily Dyeing Production Analysis Report
Functionality	:	
JS Functions	:
Created by		:	Aziz
Creation date 	: 	03-11-2014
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
echo load_html_head_contents("Daily Finished Fabric Production  Report", "../../", 1, 1,'','','');

?>	
<script>

	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php"; 
	var permission='<? echo $permission; ?>';

	var tableFilters = 
	{
		
		col_operation: {
		id: ["total_qc_qty"],
		col: [16],
		operation: ["sum"],
		write_method: ["innerHTML"]
		}
	} 

	function fn_report_generated()
	{
		var txt_job_no=document.getElementById('txt_job_no').value;	
		var order_no=document.getElementById('txt_order_no').value;
	
		if(txt_job_no!="" || order_no!="")
		{
			if(form_validation('cbo_company_id','Company')==false)
			{
				return;
			}
		}
		else
		{
			if(form_validation('cbo_company_id*txt_date_from*txt_date_to','Company*From date Fill*To date Fill')==false)
			{
				return;
			}
		}
		
	
			var data="action=report_generate"+get_submitted_data_string('cbo_company_id*cbo_unit_id*txt_job_id*txt_job_no*txt_order_id*txt_order_no*txt_date_from*txt_date_to',"../../");
			//alert(data);return;
			freeze_window(3);
			http.open("POST","requires/daily_finished_fabric_production_report_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fn_report_generated_reponse;
		
	}
	
	function fn_report_generated_reponse()
	{
		if(http.readyState == 4) 
		{
			//var reponse=trim(http.responseText).split("****"); 
			//$('#report_container2').html(reponse[0]);
			//document.getElementById('report_container').innerHTML=report_convert_button('../../'); 
			document.getElementById('report_container2').innerHTML=http.responseText;
			document.getElementById('report_container').innerHTML=report_convert_button('../../'); 
			//append_report_checkbox('table_header_1',1);
			
			//if( $("#cbo_type").val()==1 ){ setFilterGrid("table_body",-1,tableFilters1);}
			//else{ setFilterGrid("table_body",-1,tableFilters2);}
			setFilterGrid("tbl_dyeing",-1);
			show_msg('3');
			release_freezing();
		}
	}
	function openmypage_order()
	{
		
		
		if( form_validation('cbo_company_id','Company Name')==false )
		{
			return;
		}
		var txt_job_no=$('#txt_job_no').val();
		var company = $("#cbo_company_id").val();	
		//var buyer=$("#cbo_buyer_name").val();
		var page_link='requires/daily_finished_fabric_production_report_controller.php?action=order_wise_search&company='+company+'&txt_job_no='+txt_job_no; 
		var title="Search Order Popup";
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=500px,height=370px,center=1,resize=0,scrolling=0','../')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]; 
			var prodID=this.contentDoc.getElementById("txt_po_id").value;
			//alert(prodID); // product ID
			var prodDescription=this.contentDoc.getElementById("txt_po_val").value; // product Description
			$("#txt_order_no").val(prodDescription);
			$("#txt_order_id").val(prodID); 
		}
	}
	
	function openmypage_job()
	{
		if( form_validation('cbo_company_id','Company Name')==false )
		{
			return;
		}
		var companyID = $("#cbo_company_id").val();
		var cbo_unit_id = $("#cbo_unit_id").val();
		var cbo_year_id = $("#cbo_year_selection").val();
		//var cbo_month_id = $("#cbo_month").val();
		var page_link='requires/daily_finished_fabric_production_report_controller.php?action=jobnumbershow&company_id='+companyID+'&cbo_unit_id='+cbo_unit_id+'&cbo_year_id='+cbo_year_id;
		var title='Job No Search';
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=630px,height=400px,center=1,resize=1,scrolling=0','../');
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0];
			var job_no=this.contentDoc.getElementById("hide_job_no").value;
			var job_id=this.contentDoc.getElementById("hide_job_id").value;
			$('#txt_job_no').val(job_no);
			$('#txt_job_id').val(job_id);	 
		}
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
	<div style="width:100%;" align="center">
	<? echo load_freeze_divs ("../../",''); ?>
		 <form name="dailydyeingprodreport_1" id="dailydyeingprodreport_1"> 
         <h3 style="width:950px; margin-top:10px;" align="left" id="accordion_h1" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel','')">-Search Panel</h3> 
         <div id="content_search_panel" style="width:950px" >      
             <fieldset>
                 <table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
                    <thead>
                        <th class="must_entry_caption">Company Name</th>
                        <th>Unit Name</th>
                        <th>Job No </th>
                        <th>Order No </th>
                        <th class="must_entry_caption">Production Date</th>
                        <th><input type="reset" name="res" id="res" value="Reset" onClick="reset_form('dailydyeingprodreport_1','report_container*report_container2','','','')" class="formbutton" style="width:100px" /></th>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 
                                <?
                                    echo create_drop_down( "cbo_company_id", 170, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down('requires/daily_finished_fabric_production_report_controller', this.value, 'load_drop_down_unit', 'unit_name_td' );" );
                                ?>
                            </td>
                            <td id="unit_name_td">
                                <?
                                    echo create_drop_down("cbo_unit_id",150,$blank_array,"", 1, "-- All --", 0,"",0,'');
                                ?>
                            </td>
                              <td>
                            <input style="width:100px;" name="txt_job_no" id="txt_job_no" class="text_boxes" onDblClick="openmypage_job()" placeholder="Browse/Write"  />
                            <input type="hidden" name="txt_job_id" id="txt_job_id"/>
                      	 	</td>
                            <td>
                            <input style="width:100px;" name="txt_order_no" id="txt_order_no" class="text_boxes" onDblClick="openmypage_order()" placeholder="Browse/Write"  />
                            <input type="hidden" name="txt_order_id" id="txt_order_id"/>
                      	 	</td>
                            <td align="center">
                                 <input type="text" name="txt_date_from" id="txt_date_from" value="" class="datepicker" style="width:100px" placeholder="From Date"/>
                                 &nbsp;To&nbsp;
                                 <input type="text" name="txt_date_to" id="txt_date_to" value="" class="datepicker" style="width:100px" placeholder="To Date"/>
                            </td>
                            <td align="center"><input type="button" id="show_button" class="formbutton" style="width:100px" value="Show" onClick="fn_report_generated()" /></td>
                        </tr>
                        <tr>
                            <td colspan="6" align="center" width="95%">
							
							 <? 
							//echo create_drop_down( "cbo_year_selection", 70, $year,"", 1, "-- Select --", date('Y'), "",0 );		
							
							 echo load_month_buttons(1); ?></td>
                        </tr>
                    </tbody>
                </table>
            </fieldset>
        </div>
		</form>
      <div id="report_container" style="width:1500px;" margin:0 auto;></div>
    <div id="report_container2" style="width:1500px; margin:0 auto; text-align:center;"></div>
	</div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>