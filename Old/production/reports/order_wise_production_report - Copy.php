<?
/*-------------------------------------------- Comments -----------------------
Purpose			: 	This Form Will Create Order wise Production Report.
Functionality	:	
JS Functions	:
Created by		:	Bilas 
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
echo load_html_head_contents("Order Wise Production Report", "../../", 1, 1,$unicode,1,1);

?>	
<script>

if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  
var permission = '<? echo $permission; ?>';
 
var tableFilters1 = 
	{
		col_0: "none",col_24: "select",display_all_text: " -- All --",
		col_operation: { 
			id: ["total_order_quantity","total_cutting","total_emb_issue","total_emb_receive","total_sewing_input","total_sewing_out","total_iron_qnty","total_re_iron_qnty","total_finish_qnty","total_rej_value_td","total_out","total_shortage"],
			col: [6,11,13,14,15,16,17,18,19,21,22,23],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}	
	
var tableFilters2 = 
	{
		col_0: "none",col_26: "select",display_all_text: " -- All --",
		col_operation: { 
			id: ["total_order_quantity","total_cutting","total_emb_issue","total_emb_receive","total_sewing_input","total_sewing_out","total_iron_qnty","total_re_iron_qnty","total_finish_qnty","total_rej_value_td","total_out","total_shortage"],
			col: [6,13,15,16,17,18,19,20,21,23,24,25],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}			
var tableFilters3 = 
	{
		col_0: "none",col_25: "select",display_all_text: " -- All --",
		col_operation: { 
			id: ["total_order_quantity","total_cutting","total_emb_issue","total_emb_receive","total_sewing_input","total_sewing_out","total_iron_qnty","total_re_iron_qnty","total_finish_qnty","total_rej_value_td","total_out","total_shortage"],
			col: [7,12,14,15,16,17,18,19,20,22,23,24],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}	
	
var tableFilters4 = 
	{
		col_0: "none",col_27: "select",display_all_text: " -- All --",
		col_operation: { 
			id: ["total_order_quantity","total_cutting","total_emb_issue","total_emb_receive","total_sewing_input","total_sewing_out","total_iron_qnty","total_re_iron_qnty","total_finish_qnty","total_rej_value_td","total_out","total_shortage"],
			col: [7,14,16,17,18,19,20,21,22,24,25,26],
			operation: ["sum","sum","sum","sum","sum","sum","sum","sum","sum","sum","sum"],
			write_method: ["innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML","innerHTML"]
		}
 	}	
			
function fn_report_generated()
{
	if (form_validation('cbo_company_name*cbo_type','Comapny Name*Report Type')==false)//*txt_date_from*txt_date_to----*From Date*To Date
	{
		return;
	}
	else
	{
		
		var data="action=report_generate"+get_submitted_data_string('cbo_garments_nature*cbo_company_name*cbo_buyer_name*cbo_location*cbo_floor*cbo_type*txt_date_from*txt_date_to*txt_order_no',"../../");
		freeze_window(3);
		http.open("POST","requires/order_wise_production_report_controller.php",true);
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
		document.getElementById('report_container').innerHTML=report_convert_button('../../'); 
		//append_report_checkbox('table_header_1',1);
		//append_report_checkbox('table_header_2',1); 			
		//setFilterGrid("table_body_1",-1,tableFilters1);
		//setFilterGrid("table_body_2",-1,tableFilters2);
		
		var type=$('#cbo_type').val();
		
		append_report_checkbox('table_header_1',1);
		if(type==1) setFilterGrid("table_body",-1,tableFilters1);
		else if(type==2) setFilterGrid("table_body",-1,tableFilters2);
		else if(type==3) setFilterGrid("table_body",-1,tableFilters3);
		else if(type==4) setFilterGrid("table_body",-1,tableFilters4);
 		//alert(document.getElementById('graph_data').value);
	 	//show_graph( "", document.getElementById('graph_data').value, "column", "chartdiv", "", "../../", '',300, 500 );
		//show_graph( "", document.getElementById('graph_data').value, "column", "chartdiv", "", "../../", '',300,500 );
		//show_chart(document.getElementById('graph_data').value);
		var dd=document.getElementById('graph_data').value;
		var ndata=dd.split("\n");
		var dar=""; var cap="";
		for(var i=0; i<ndata.length; i++)
		{
			var tdata=ndata[i].split(";");
			 if(dar=="") dar=500000; else dar=dar+"*"+tdata[1];
			  if(cap=="") cap=tdata[0]; else cap=cap+"*"+tdata[0];
		}
		//alert(dar)
		 //LogiChart( "chartdiv", dar,cap, 500, 300, 1 , "009900");
		
		show_msg('3');
		release_freezing();
 	}
	
}

function show_chart( data )
{
	 	
		$.jqplot.config.enablePlugins = true;
		var s1ss=Array();
		var tickssss=Array();
		var ndata=data.split("\n");
		for(var i=0; i<ndata.length; i++)
		{
			var tdata=ndata[i].split(";");
			 s1ss[i]=tdata[1]*1 ;
			 tickssss[i]= tdata[0] ;
		}
        plot1 = $.jqplot('chartdiv', [s1ss], {
            // Only animate if we're not using excanvas (not in IE 7 or IE 8)..
            animate: !$.jqplot.use_excanvas,
            seriesDefaults:{
                renderer:$.jqplot.BarRenderer,
                pointLabels: { show: true }
            },
			cursor: {
				show: true,
				tooltipLocation:'sw', 
				zoom:true
			}, 
            axes: {
                xaxis: {
                    renderer: $.jqplot.CategoryAxisRenderer,
                    ticks: tickssss
                }
				
            },
            highlighter: { show: false }
        });
    	$('#chartdiv').bind('jqplotDataHighlight', 
            function (ev, seriesIndex, pointIndex, data) {
               	//alert(data);
			    //$('#info2b').html('series: '+seriesIndex+', point: '+pointIndex+', data: '+data+ ', pageX: '+ev.pageX+', pageY: '+ev.pageY);
            }
        );
}
function openmypage_remark(po_break_down_id,item_id,country_id,action)
	{
		var garments_nature = $("#cbo_garments_nature").val();
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&country_id='+country_id+'&action='+action, 'Remarks Veiw', 'width=550px,height=450px,center=1,resize=0,scrolling=0','../');
	}

function openmypage_order(po_break_down_id,item_id,country_id,action)
	{
		//var garments_nature = $("#cbo_garments_nature").val();
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&country_id='+country_id+'&action='+action, 'Order Quantity', 'width=750px,height=350px,center=1,resize=0,scrolling=0','../');
	}
	

	function openmypage(po_break_down_id,item_id,action,location_id,floor_id,dateOrLocWise,country_id)
	{
		
		if(action==2 || action==3)
			var popupWidth = "width=1050px,height=350px,";	
		else
			var popupWidth = "width=750px,height=350px,";
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&action='+action+'&location_id='+location_id+'&floor_id='+floor_id+'&dateOrLocWise='+dateOrLocWise+'&country_id='+country_id, 'Production Quantity', popupWidth+'center=1,resize=0,scrolling=0','../');
	}
	
	function openmypage_rej(po_id,item_id,action)
	{
		//var garments_nature = $("#cbo_garments_nature").val();
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/order_wise_production_report_controller.php?po_id='+po_id+'&item_id='+item_id+'&action='+action, 'Reject Quantity', 'width=500px,height=350px,center=1,resize=0,scrolling=0','../');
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
	
	function disable_order( val )
	{
		if(val!=1)
		{
			$('#txt_order_no').val('');
			$('#txt_order_no').attr('disabled','disabled');
		}
		else
		{
			//$('#txt_order_no').val('');
			$('#txt_order_no').removeAttr('disabled','disabled');
		}
	}
	 
</script>

</head>
 
<body onLoad="set_hotkey();">

<form id="dateWiseProductionReport_1">
    <div style="width:100%;" align="center">    
    
        <? echo load_freeze_divs ("../../",'');  ?>
         
         <h3 style="width:1050px; margin-top:20px;" align="left" id="accordion_h1" class="accordion_h" onClick="accordion_menu( this.id,'content_search_panel', '')"> -Search Panel</h3> 
         <div id="content_search_panel" >      
         <fieldset style="width:1050px;">
             <table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" align="center">
               <thead>                    
                        <th width="140" class="must_entry_caption">Company Name</th>
                        <th width="110">Buyer Name</th>
                        <th width="110">Location</th>
                        <th width="110">Floor</th>
                        <th width="110" class="must_entry_caption">Type</th>
                        <th width="75">Order No</th>
                        <th width="80">Grmnts Nature</th>
                        <th width="" >Shipment Date</th><!--class="must_entry_caption"-->
                        <th width="75"><input type="reset" id="reset_btn" class="formbutton" style="width:70px" value="Reset" /></th>
                 </thead>
                <tbody>
                <tr class="general">
                    <td> 
                        <?
                            echo create_drop_down( "cbo_company_name", 140, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down( 'requires/order_wise_production_report_controller',this.value, 'load_drop_down_buyer', 'buyer_td' );load_drop_down( 'requires/order_wise_production_report_controller', this.value, 'load_drop_down_location', 'location_td' );" );
                        ?>
                    </td>
                    <td id="buyer_td">
                        <? 
                            echo create_drop_down( "cbo_buyer_name", 110, $blank_array,"", 1, "-- Select Buyer --", $selected, "",1,"" );
                        ?>
                    </td>
                    <td id="location_td">
                    	<? 
                            echo create_drop_down( "cbo_location", 110, $blank_array,"", 1, "-- Select --", $selected, "",1,"" );
                        ?>
                    </td>
                    <td id="floor_td">
                    	<? 
                            echo create_drop_down( "cbo_floor", 110, $blank_array,"", 1, "-- Select --", $selected, "",1,"" );
                        ?>
                    </td>
                    <td>
                    	<? 
                            $arr = array(1=>"Show Order Wise",2=>"Show Order Location & Floor Wise",3=>"Show Order Country Wise",4=>"Show Order Country Location & Floor Wise");
							echo create_drop_down( "cbo_type", 110, $arr,"", 1, "-- Select --", 1, "disable_order(this.value)",0,"" );
                        ?>
                    </td>
                    <td>
                        <input name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:70px" placeholder="Order No" >
                    </td> 
                    <td>
                    	<? 
                            $arr = array(1=>"ALL",2=>"Woven",3=>"Knit");
							echo create_drop_down( "cbo_garments_nature", 70, $arr,"", 0, "-- Select --", $selected, "",0,"" );
                        ?>
                    </td>   
                    <td><input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" placeholder="From Date" >&nbsp; To
                    <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px"  placeholder="To Date"  ></td>
                    <td>
                        <input type="button" id="show_button" class="formbutton" style="width:70px" value="Show" onClick="fn_report_generated(0)" />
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
<script class="include" type="text/javascript" src="../../js/chart/logic_chart.js"></script>
</html>
