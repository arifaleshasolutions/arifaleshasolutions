 <? 
	session_start(); 
 echo load_html_head_contents("Graph", "", "", $popup, $unicode, $multi_select, 1);
 //include('includes/common.php');
 function add_month($orgDate,$mon){
  $cd = strtotime($orgDate);
  $retDAY = date('Y-m-d', mktime(0,0,0,date('m',$cd)+$mon,1,date('Y',$cd)));
  return $retDAY;
}
?>
<style>
.stack_company
{
	visibility:visible;
}

</style>

<script>
	function change_color(v_id,e_color)
	{
		var clss;
		$('td').click(function() {
			var myCol = $(this).index();
			clss='res'+myCol;
		
		});
		
		if (document.getElementById(v_id).bgColor=="#33CC00")
		{
			document.getElementById(v_id).bgColor=e_color;
			$('.'+clss).removeAttr('bgColor');
		}
		else
		{
			document.getElementById(v_id).bgColor="#33CC00";
			$('.'+clss).attr('bgColor','#33CC00');
		}
	}
</script>

<div style="margin-top:5px"><a href="##" onClick='show_graph( "settings_value", "data_value", "column", "chartdiv", "", "", 1, 400, 750 )'>Value Wise</a>&nbsp;&nbsp;<a href="##" onClick='show_graph( "settings_qnty", "data_qnty", "column", "chartdiv", "", "", 1, 400, 750 )'>Quantity Wise</a>&nbsp;&nbsp;<a href="index.php?g=1">Dash Board</a>&nbsp;&nbsp;<a href="index.php?g=2">Today Hourly Prod.</a>&nbsp;&nbsp;<a href="index.php?g=3">Trend Monthly</a>&nbsp;&nbsp;<a href="index.php?g=4">Trend Daily</a></div>

<table width="1050" cellpadding="0" cellspacing="0">
    	<tr>
        	<td height="30" valign="middle" align="center" colspan="2">
            	<font size="2" color="#4D4D4D"> <strong><span id="caption_text"></span> <? // echo "$start_yr"."-"."$end_yr"; ?></strong></font>
            </td>
            <td colspan="2" rowspan="2" valign="top" align="center"> 
           <!-- <br />
            	<a href="##" onClick='show_graph( "settings_value", "data_value", "column", "chartdiv", "", "", 1, 400, 750 )'>Value Wise</a>&nbsp;&nbsp;<a href="##" onClick='show_graph( "settings_qnty", "data_qnty", "column", "chartdiv", "", "", 1, 400, 750 )'>Quantity Wise</a>&nbsp;&nbsp;<a href="index.php?g=1">Dash Board</a>
                
                 &nbsp;&nbsp;<a href="##" onClick="set_stack_graph(0)">Stack Chart</a><br>
            	 <a href="##" onClick="set_intimates_qnty_graph()">Product Category WIse Quantity</a><br><a href="##" onClick="set_intimates_value_graph()">Product Category WIse Value</a><br> --><br><br> 
                 <div class="stack_company" id="stack_company">
                 <? 
					echo create_drop_down( "cbo_company_name", 172, "select company_name, id from lib_company where core_business=1 and status_active=1 and is_deleted=0 order by company_name asc","id,company_name", 1, "All Company", $selected, "set_stack_graph( this.value )" );
				?>
                </div>
                <div style="margin-left:5px; margin-top:5px">
                	<table class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" width="360">
                    	<thead>
                        	<th width="55">Month</th>
                            <th>Proj.</th>
                            <th>Conf.</th>
                            <th>Total</th>
                            <th>Ship Out</th>
                            <th>%</th>
                        </thead>
                        <tbody>
                        <?
							$month_prev=add_month(date("Y-m-d",time()),-3);
							$month_next=add_month(date("Y-m-d",time()),8);
							
							$start_yr=date("Y",strtotime($month_prev));
							$end_yr=date("Y",strtotime($month_next));
							
							if($db_type==0) 
							{
								$manufacturing_company=return_field_value("group_concat(comp.id)","lib_company as comp", "comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 $company_cond");
							}
							else
							{
								$manufacturing_company= return_field_value("LISTAGG(comp.id, ', ') WITHIN GROUP (ORDER BY comp.id) company","lib_company comp", "comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 $company_cond","company");
							}
							//select wm_concat(comp.id) as company from lib_company comp where comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 
						//	echo $manufacturing_company;
							//$exFactory_arr=return_library_array( "select po_break_down_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where status_active=1 and is_deleted=0 group by po_break_down_id", "po_break_down_id", "ex_factory_qnty");
							$exFactory_arr=array();
							$data_arr=sql_select( "select po_break_down_id, country_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where status_active=1 and is_deleted=0 group by po_break_down_id, country_id");
							foreach($data_arr as $row)
							{
								$exFactory_arr[$row[csf('po_break_down_id')]][$row[csf('country_id')]]=$row[csf('ex_factory_qnty')];
							}
							
							for($e=0;$e<=11;$e++)
							{
								$tmp=add_month(date("Y-m-d",strtotime($month_prev)),$e);
								$yr_mon_part[$e]=date("Y-m",strtotime($tmp));
							}
							$i=1; $totConfQty=0; $totProjQty=0; $totExFactoryQty=0; $grandTotQty=0;
							foreach($yr_mon_part as $key=>$val)
							{
								if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
								
								//$sql="select group_concat(b.id) as po_id, sum(CASE WHEN b.is_confirmed=1 THEN b.po_quantity*a.total_set_qnty END) AS 'confPoQty', sum(CASE WHEN b.is_confirmed=2 THEN b.po_quantity*a.total_set_qnty END) AS 'projPoQty' from wo_po_details_master as a, wo_po_break_down as b where a.job_no=b.job_no_mst and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and b.pub_shipment_date like '".$val."-%"."'";
								
								if($db_type==0) 
								{
									$sql="select b.id as po_id, a.country_id, sum(CASE WHEN b.is_confirmed=1 THEN a.order_quantity ELSE 0 END) AS 'confpoqty', sum(CASE WHEN b.is_confirmed=2 THEN a.order_quantity ELSE 0 END) AS 'projpoqty' from wo_po_color_size_breakdown as a, wo_po_break_down as b, wo_po_details_master as c where a.po_break_down_id=b.id and b.job_no_mst=c.job_no and c.company_name in($manufacturing_company) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and a.country_ship_date like '".$val."-%"."' group by b.id, a.country_id";
								}
								else
								{
									$sql="select b.id as po_id, a.country_id, sum(CASE WHEN b.is_confirmed=1 THEN a.order_quantity ELSE 0 END) AS confpoqty, sum(CASE WHEN b.is_confirmed=2 THEN a.order_quantity ELSE 0 END) AS projpoqty from wo_po_color_size_breakdown a, wo_po_break_down b, wo_po_details_master c where a.po_break_down_id=b.id and b.job_no_mst=c.job_no and c.company_name in($manufacturing_company) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and to_char(a.country_ship_date,'YYYY-MM-DD') like '".$val."-%"."' group by b.id, a.country_id";	
								}
								//echo $sql ;die;
								$result=sql_select($sql);
								/*$projPoQty=$result[0]['projPoQty'];
								$confPoQty=$result[0]['confPoQty'];
								$totQty=$projPoQty+$confPoQty;
								$exFactoryQty=0;
								$po_id=explode(",",$result[0]['po_id']);
								foreach($po_id as $id)
								{
									$exFactoryQty+=$exFactory_arr[$id];
								}*/
								
								$confPoQty=0; $projPoQty=0; $exFactoryQty=0;
								foreach($result as $row)
								{ 
									$confPoQty+=$row[csf('confpoqty')]; 
									$projPoQty+=$row[csf('projpoqty')];
									$exFactoryQty+=$exFactory_arr[$row[csf('po_id')]][$row[csf('country_id')]];
								}
								
								$totQty=$projPoQty+$confPoQty;
								$perc=($exFactoryQty/$totQty)*100;
								
								echo '<tr bgcolor="'.$bgcolor.'" onClick="change_color('."'tr_".$i."','".$bgcolor."'".')" id="tr_'.$i.'">';
								echo '<td>'.date("M",strtotime($val))."'".date("y",strtotime($val)).'</td>
										<td align="right">'.number_format($projPoQty,0).'</td>
										<td align="right">'.number_format($confPoQty,0).'</td>
										<td align="right">'.number_format($totQty,0).'</td>
										<td align="right">'.number_format($exFactoryQty,0).'</td>
										<td align="right">'.number_format($perc,2).'</td>';
								echo '</tr>';
								
								$totProjQty+=$projPoQty;
								$totConfQty+=$confPoQty;  
								$totExFactoryQty+=$exFactoryQty; 
								$grandTotQty+=$totQty;
								
								$i++;
							}
						?>
                        </tbody>
                        <tfoot>
                        	<th>Total</th>
                            <th><? echo number_format($totProjQty,0); ?></th>
                            <th><? echo number_format($totConfQty,0); ?></th>
                            <th><? echo number_format($grandTotQty,0); ?></th>
                            <th><? echo number_format($totExFactoryQty,0); ?></th>
                            <th><? $totPerc=($totExFactoryQty/$grandTotQty)*100; echo number_format($totPerc,2); ?></th>
                        </tfoot>
                    </table>
                </div>
                
                <!--  <a href="##" onClick="generate_site_map()">Full Site Map</a>  -->
            </td>
        </tr>
        
        <tr>
        	<td width="8" bgcolor=" ">
        	<td align="center" height="400" width="750">
        		<div id="chartdiv" style="width:750px; height:200px; background-color:#FFFFFF"></div>
            </td>
             
        </tr>
        <tr>
        	<td height="8" colspan="2" bgcolor=" "></td>
            <td width="8" bgcolor=""></td> <!--#00CCFF-->
            <td></td>
        </tr>
        <tr>
        	<td colspan="2">
            	<table width="100%">
                	<tr>
                    	<td width="150"></td>
                        <td  align="right" valign="top">Copyright</td>
                        <td align="right" valign="top" width="310"> <img src="images/logic/logic_bottom_logo.png" height="65" width="300" /> 
                        </td>
                    </tr>
                </table>
            </td>
        	 <td colspan="7" ></td>
        </tr>
	</table>
    
    
    <script>
	 
	/*  
	function set_stack_graph( str )
	{
		 document.getElementById('stack_company').style.visibility="visible";
		 document.getElementById('cbo_company_name').value=str;
		 
		var sel = document.getElementById('cbo_company_name');
		var myTest  =sel.options[sel.selectedIndex].text;
		document.getElementById('caption_text').innerHTML="Monthly Order Status (Quantity Wise) of : "+ sel.options[sel.selectedIndex].text;
		var params = 
		{
			bgcolor:"#FFFFFF"
		};
		// alert(str);
		var flashVars = 
		{
			path: "ext_resource/amcharts/flash/", 
			settings_file: "settings_stack.php?comp="+str,
			data_file: "data_stack.php?comp="+str
			
		};        
		// change 8 to 80 to test javascript version            
		if (swfobject.hasFlashPlayerVersion("8"))
		{
			swfobject.embedSWF("ext_resource/amcharts/flash/amcolumn.swf", "chartdiv", "1000", "400", "8.0.0", "../../../amcharts/flash/expressInstall.swf", flashVars, params);
		}
		else
		{
			// Note, as this example loads external data, JavaScript version might only work on server
			var amFallback = new AmCharts.AmFallback();
			amFallback.pathToImages = "../../../amcharts/javascript/images/";
			amFallback.settingsFile = flashVars.settings_file;
			amFallback.dataFile = flashVars.data_file;				
			amFallback.type = "column";
			amFallback.write("chartdiv");
		}
	}
	
	
	
	function set_value_graph()
	{
		document.getElementById('stack_company').style.visibility="hidden";
		document.getElementById('caption_text').innerHTML="Monthly Order Status (Value Wise) for Year: ";
		var params = 
		{
			bgcolor:"#CCCCCC"
		};
		
		var flashVars = 
		{
			path: "ext_resource/amcharts/flash/", 
			settings_file: "settings_value.php",
			data_file: "data_value.php"
		};        
		// change 8 to 80 to test javascript version            
		if ( swfobject.hasFlashPlayerVersion("8") )
		{
			swfobject.embedSWF("ext_resource/amcharts/flash/amcolumn.swf", "chartdiv", "800", "400", "8.0.0", "../../../amcharts/flash/expressInstall.swf", flashVars, params);
		}
		else
		{
			// Note, as this example loads external data, JavaScript version might only work on server
			var amFallback = new AmCharts.AmFallback();
			amFallback.pathToImages = "../../../amcharts/javascript/images/";
			amFallback.settingsFile = flashVars.settings_file;
			amFallback.dataFile = flashVars.data_file;				
			amFallback.type = "column";
			amFallback.write("chartdiv");
		} 
	}
	*/
	window.onload = function()
	{
		//show_graph( "settings_qnty", "data_qnty", "column", "chartdiv", "", "", 1, 400, 800 )
		show_graph( "settings_value", "data_value", "column", "chartdiv", "", "", 1, 400, 750 );
		 
	}	
	</script>