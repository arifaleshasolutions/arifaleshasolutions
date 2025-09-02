<?
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
//echo load_html_head_contents("Order Info","", 1, 1, $unicode,1,'../');
echo load_html_head_contents("Planning Board","../", 1, 1, $unicode,'','');
//load_html_head_contents($title, $path, $filter, $popup, $unicode, $multi_select, $am_chart)

$cdate=date("dmY",time());
?>	

<style>

.top_header
{
	font-size:13px;
	height:22px;
	background-color:#C8E4C2;
	color:#000000;
	text-align:center;
	border:1px solid; border-color:#CC3333; height:25px
	display: block ;
}

#tbl_footer tr td
{
	border:1px dotted; border-color:#0066FF; height:25px
}

.top_headerss
{ 
	color: #000 ;
	background-color: #C8E4C2 ;
	border-right: 2px inset #CCCCCC ;
	border-bottom: 5px outset #CCCCCC ;
	height:25px;
	vertical-align:middle; 
	text-align:center;
}

.top_headerss_off
{ 
	color: #000 ;
	background-color:#E6E6E6;
	border-right: 2px inset #CCCCCC ;
	border-bottom: 5px outset #CCCCCC ;
	height:25px;
	vertical-align:middle; 
	text-align:center;
}

.left_header
{ 
	color: #000 ;
	background-color: #C8E4C2 ;
	border-right: 5px outset #CCCCCC ;
	border-bottom: 2px inset #CCCCCC ;
	display: block ;
	height:25px;
	vertical-align:middle;
	padding-left:10px;
}

.verticalStripes1
{
	-webkit-touch-callout: none;
	-webkit-user-select: none;
	-khtml-user-select: none;
	-moz-user-select: -moz-none;
	-ms-user-select: none;
	user-select: none;
	border:1px solid; border-color:#DDDDDD; height:25px;
}

.verticalStripes_off
{
	-webkit-touch-callout: none;
	-webkit-user-select: none;
	-khtml-user-select: none;
	-moz-user-select: -moz-none;
	-ms-user-select: none;
	user-select: none;
	border:1px solid; border-color:#DDDDDD; height:25px;
	background-color:#E6E6E6;
}
 
#footer {
    position: absolute;
	width:70%; height:50px; background-color:#33CC33; display:none;
}
 
#selection_line_vert
{
    position: absolute;
    z-index: 10;
    top: -25px;
    width: 1px;
    height: 100%;
    background-color: steelblue;
}

#selection_line_hor
{
    position: absolute;
    z-index: 10;
    top: -25px;
    width: 100%;
    height: 1px;
    background-color: steelblue;
	margin-left:170px;
}

.plan_crossed_bar {
    width:200px;
    height:50px;
    border:0px solid black;
    position:relative;
	background:#9C8AE3;
	border-radius:10px;
	margin-top:2px;
	display:none;
}
 
.now_moving
{
	background: repeating-linear-gradient(45deg, #FF0000, white 1px, #FF0000 5px, #FF0000 7px) top left fixed;
}

.testdiv {
    width:200px;
    height:50px;
    border:0px solid black;
    position:relative;
	background:#0AE7E1;
	border-radius:10px;
	margin-top:2px;
	display:none;
}

.testdiv_freeze {
    width:200px;
    height:50px;
    border:0px solid black;
    position:relative;
	background:#0AE7E1;
	border-radius:10px;
	margin-top:2px;
	display:none;
}

.progress{
    z-index;1;
    width:0px;
    height:70%;
	margin-top:2px;
    position:absolute;
    background:#70BC3D; 
    left:0px;
    top:0px;
	border-radius:10px;
}
.plan_foot_header td
{
	background-color:#CCC;
	font-weight:bold;
	font-size:12px;
	color:#FF0000;
}

</style>

<link type="text/css" href="swdata/contextMenu.css">
 
<script type="text/javascript"> 

var cdate="";

function context_menu_operation( e, tid, operation, isdiv )
{
	if( isdiv==0 )
	{
		//alert(tid);return;
		 
		var td=tid.split("-");//tdbody8-10102014
		//var d_line=td[2].split("-");
		
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'requires/planning_board_controller.php?action=order_popup&pline='+td[1]+'&pdate='+td[2]+'&cdate='+cdate, '', 'width=1050px,height=350px, center=1,resize=0,scrolling=0','')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0];
			var theemail=this.contentDoc.getElementById("selected_job");
			if (theemail.value!="")
			{
				//FAL-14-00122_771_500_03-DEC-12_136646_03-DEC-12_1024483.09.40______7**09-10-2014**200****1**14-10-2014**300______2**800**100**1200
				var tmp=theemail.value;
				var tmpd=tmp.split("______");
				var vline=tmpd[1].split("****");
				var linid="";
				var pdates="";
				var plength="";
				var podtls="";
			 //	alert(tmp);
				var pqnty="";
				for(var m=0; m<vline.length; m++)
				{
					var tline=vline[m].split("**");
					if( linid=="" ) linid=tline[0]; else linid=linid+"_"+tline[0];
					
					var vd=tline[1].replace('-', ''); var vdt=vd.replace('-', '')
					if(pdates=="") pdates=vdt; else pdates=pdates+"_"+vdt; 
					
					if( plength=="" ) plength=get_production_days( tmpd[2], tline[2] ); else plength=plength+"_"+get_production_days( tmpd[2], tline[2] ); 
					
					if(podtls=="") podtls=tmpd[2]+"**"+vline[m];
				//tline[0]+"__"+vcompl[4]+"__"+vcompl[5]+"__"+tline[4]+"__"+tline[3]+"__"+tline[2]+"__"+tline[1]+"__"+tline[4]+"__"+tline[4]; 
					else podtls=podtls+"****"+tmpd[2]+"**"+vline[m]; 
					//2**800**100**1200**3769**10** 2**28-12-2014.5**5000**5.5**10****3**28-12-2014.0**5000**5**11
					//3**600**100**1200**2426**0**6**31-12-2014**12300** **0
					
					if( pqnty=="" ) pqnty=tline[2]; else pqnty=pqnty+"_"+tline[2]; 
				}
				//alert(podtls);
				draw_chart( linid, pdates, plength, podtls, pqnty );	
				
			}
		}
	}
	else if( isdiv==1 )
	{
		if(operation==1)// Cut Div
		{
			//var tid =this.id;
			
			var valss=$('#'+tid).attr('title');
			
			leftsize=0;
			var valssa=valss.split("__");
			var leftsize=e.clientX-valssa[1];
			sval=0;
			var rightsize=valssa[0]-leftsize;
			var name=valssa[2].split("x");
			$('#'+tid).width( leftsize );
			
			$('#'+tid).attr('title',leftsize+"__"+valssa[1]+"__"+name[0]+"__"+valssa[3]);
			//alert(leftsize+"__"+valssa[1]+"__"+name[0]+"__"+valssa[3]);  return;
			var $button =$( "#namee" ).clone();
			eval($('#bodycont').append($button));
			$($button).css( {
				'position': 'absolute',
				'left': e.clientX+'px',
				'top': valssa[3]+'px', //$(this).parent().offset().top
				'width': rightsize+'px',
				'z-index':500,
				'display':'block', 
			});
			k++;
			//$($button).attr('onClick','check( this.id )');
			//$($button).attr('title',rightsize+"__"+e.clientX);
			$($button).attr('title',rightsize+"__"+e.clientX+"__"+''+name[0]+"x"+k+"__"+valssa[3]+"__"+tid);
			$($button).attr('id','mdv'+name[0]+"x"+k); 
			//////alert('Clicked!'+valssa[2] +"="+k+"="+leftsize +"="+rightsize );
			fval=0;xpos=0;
			$('#'+tid).width( leftsize );
		}
		if(operation==2)// Reverse Join Cut Div
		{
			var cdivid=$('#'+tid).attr('title');
			var cdivid=cdivid.split("__");
			if(!cdivid[4]) return;
			var odivid=$('#'+cdivid[4]).attr('title');
			var odivid=odivid.split("__");
			 
			var newwidth=cdivid[0]*1+odivid[0]*1;
			$('#'+cdivid[4]).width( newwidth );
			$('#'+cdivid[4]).attr('title',newwidth+"__"+odivid[1]+"__"+''+odivid[2]+"__"+odivid[3]+"__"+tid);
			$('#mdv'+cdivid[2]).remove();
		}
		if(operation==5)// Remove Div
		{
			$('#'+tid).remove();
		}
	}
	   
}
 //draw_chart( linid, pdates, plength, '1' );
 cdate="<? echo $cdate; ?>";
 var off_day_array=''; 
 var prodcution_data=new Array();	 
function populate_line()
{
	var vd=$('#txt_start_date').val().replace('-', ''); var cdate=vd.replace('-', '') ;
	$('#txt_cdate').val(cdate);
	 
	var data=$('#cbo_company_mst').val()+"__"+$('#cbo_location_name').val()+"__"+$('#txt_start_date').val();
	show_list_view(data,'show_plan_details','plan_container','requires/planning_board_controller','');
	prodcution_data.length=0;
	off_day_array=$('#off_day_data').val();
	$('#off_day_data').val('');
	var old_plan_data=$('#old_plan_data').val();
	$('#old_plan_data').val('');
	var old_plan_data_arr=old_plan_data.split("**__**");
	var dd=$('#txt_production_data').val();
	var tmpprd=dd.split("**");
	$('#txt_production_data').val('');
	for(var n=0; n<tmpprd.length; n++)
	{
		var tmp=tmpprd[n].split("_");
		prodcution_data[tmp[0]]=tmp[1];
	}
	for(var l=0; l<old_plan_data_arr.length; l++)
	{
		if(old_plan_data_arr[l]!="")
		{
			var tmp=old_plan_data_arr[l];
			var tmpd=tmp.split("______");
			var vline=tmpd[1].split("****");
			var vcompl=tmpd[2].split("**");
			var linid="";
			var pdates="";
			var plength="";
			var pqnty="";
			var podtls="";
			 
			for(var m=0; m<vline.length; m++)
			{
				var tline=vline[m].split("**");
				if(linid=="") linid=tline[0]; else linid=linid+"_"+tline[0];
				var vd=tline[1].replace('-', ''); var vdt=vd.replace('-', '')
				if(pdates=="") pdates=vdt; else pdates=pdates+"_"+vdt; 
				if( plength=="" ) plength=tline[3]; else plength=plength+"_"+tline[3]; 
				if(pqnty=="") pqnty=tline[2]; else pqnty=pqnty+"_"+tline[2];
				
				if(podtls=="") podtls=tmpd[2]+"**"+vline[m];
				else podtls=podtls+"****"+tmpd[2]+"**"+vline[m]; 
			}
			draw_chart( linid, pdates, plength, podtls, pqnty );	
		}
	}
}

function fnc_save_planning( )
{
	var total_plan=0;
	var poid="";
	var cmpid="";
	var cmpstart="";
	var cmpinc="";
	var cmptarg="";
	var planqty="";
	var startdate="";
	var starttime="";
	var enddate="";
	var endtime="";
	var lineid="";
	var duratin="";
	var rowid="";
	var updid="";
	var planid="";
	var isedited="";
	var isnew="";
	$( "#plan_container .testdiv" ).each(function() {
		if(total_plan==0)
		{
			poid=$(this).attr('po_id');
			cmpid=$(this).attr('compid');
			cmpstart=$(this).attr('compstart');
			cmpinc=$(this).attr('compinc');
			cmptarg=$(this).attr('comptarg');
			lineid=$(this).attr('line_id');
			var startdt=$(this).attr('start_date').split(".");
			
			startdate=startdt[0]; //porest[2].substr(4, 4)+"-"+porest[2].substr(2, 2)+"-"+porest[2].substr(0, 2);
			starttime=startdt[1]; //porest[2].substr(4, 4)+"-"+porest[2].substr(2, 2)+"-"+porest[2].substr(0, 2);
			duratin=$(this).attr('duration');
			planqty=$(this).attr('plan_qnty');
			enddate=$(this).attr('enddate');
			updid=$(this).attr('upd_id');
			planid=$(this).attr('plan_id');
			isnew=$(this).attr('isnew');
			isedited=$(this).attr('isedited');
		}
		else
		{
			poid=poid+"**"+$(this).attr('po_id');
			cmpid=cmpid+"**"+$(this).attr('compid');
			cmpstart=cmpstart+"**"+$(this).attr('compstart');
			cmpinc=cmpinc+"**"+$(this).attr('compinc');
			cmptarg=cmptarg+"**"+$(this).attr('comptarg');
			lineid=lineid+"**"+$(this).attr('line_id');
			
			var startdt=$(this).attr('start_date').split(".");
			
			startdate=startdate+"**"+startdt[0]; //porest[2].substr(4, 4)+"-"+porest[2].substr(2, 2)+"-"+porest[2].substr(0, 2);
			starttime=starttime+"**"+startdt[1];
			
			//startdate=startdate+"**"+$(this).attr('start_date');//porest[2].substr(4, 4)+"-"+porest[2].substr(2, 2)+"-"+porest[2].substr(0, 2);
			duratin=duratin+"**"+$(this).attr('duration');
			planqty=planqty+"**"+$(this).attr('plan_qnty');
			enddate=enddate+"**"+$(this).attr('enddate');
			updid=updid+"**"+$(this).attr('upd_id');
			planid=planid+"**"+$(this).attr('plan_id');
			isnew=isnew+"**"+$(this).attr('isnew');
			isedited=isedited+"**"+$(this).attr('isedited');
		}
		
		total_plan++;
		//FAL-14-01123_2426_120000_22-SEP-14_0121613-1686_22-SEP-14_0121613-1686______2**800**100**1200***2***17122014***42.5***50000***2015-01-28
	});
	var operation=0;
	var data="action=save_update_delete&operation="+operation+"&num_row="+total_plan+"&poid="+poid+"&cmpid="+cmpid+"&cmpstart="+cmpstart+"&cmpinc="+cmpinc+"&cmptarg="+cmptarg+"&lineid="+lineid+"&startdate="+startdate+"&duratin="+duratin+"&planqty="+planqty+"&enddate="+enddate+"&planid="+planid+"&updid="+updid+"&isnew="+isnew+"&isedited="+isedited;
	 
	//freeze_window(operation);  +get_submitted_data_string('cbo_location_name*cbo_company_mst',"../")
	http.open("POST","requires/planning_board_controller.php",true);
	http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	http.send(data);
	http.onreadystatechange = fnc_save_planning_response;
	//alert( startdate );
	//alert(total_plan);
}
function fnc_save_planning_response()
{
	if(http.readyState == 4) 
	{
		var response=trim(http.responseText).split('**');
		alert(http.responseText);
		//show_msg(response[0]);
		
		 
		
		//release_freezing();
	}
}

</script>
</head>

<body>
 
<div id="namee" class="testdiv" style=" height:15px;"></div>
<div id="namee_partial" class="plan_crossed_bar" style="height:15px;"></div>

<span id="selection_line_vert"></span>
<span id="selection_line_hor"></span>
<center>
<table width="900" class="rpt_table" rules="all" border="0" cellpadding="0" cellspacing="0">
	<tr>
    	<td>Company Name
        <input type="hidden" id="txt_cdate">
        </td>
        <td>
        	<? 
				echo create_drop_down( "cbo_company_mst", 150, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name",1, "-- Select Company --", '',"load_drop_down( 'requires/planning_board_controller', this.value, 'load_drop_down_location', 'location_td' );" );
			?>
        </td>
        <td>Location Name</td>
        <td id="location_td">
        	<? 
				echo create_drop_down( "cbo_location_name", 150, $blank_array,"",1, "-- Select Location --" );
			?>
        </td>
        <td>Plan Start Date</td>
        <td>
        	<input type="text" class="datepicker" value="<? echo date("d-m-Y",time()); ?>" readonly style="width:100px" id="txt_start_date">
        </td>
        <td height="35" valign="top">
        	<input type="button" name="generate" class="formbutton" style="width:120px" value="Generate Board" onClick="populate_line()" >
        </td>
    </tr>
</table>

<span id="plan_container"></span>
 
<table width="100%">
	<tr>
    	<td width="100%" align="center" valign="bottom">
        	<div id="footer" style=" position:fixed; opacity:0.7; z-index:900; width:950px; height:200px; background-color:#DEE9D8; bottom: 0px; ">
                <table width="100%" id="tbl_footer" cellspacing="0" cellpadding="2">
                	<tr class="plan_foot_header">
                    	<td width="100" align="center">Company Name</td>
                        <td width="100" align="center">Location Name</td>
                        <td width="100" align="center">Job No</td>
                        <td width="100" align="center">Style Ref</td>
                        <td width="100" align="center">Order No</td>
                        <td width="100" align="center">Receive Date</td>
                        <td width="100" align="center">Shipment Date</td>
                        <td width="100" align="center">Order Quantity</td>
                        <td align="center">Planned Quantity </td>
                    </tr>
                	<tr>
                    	<td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                        <td  id="cid" align="center"></td>
                    </tr>
                    
                    <tr>
                    	<td  align="center" colspan="9">
                        	<table width="100%" cellspacing="0" cellpadding="0">
                            	<tr>
                                	<td></td>
                                    <td>Knitting Start</td>
                                    <td>Knitting End</td>
                                    <td>Fin. Fab. Prod. Start</td>
                                    <td>Fin. Fab. Prod. End</td>
                                    <td>Cut Start</td>
                                    <td>Cut End</td>
                                    <td>Sew Trim Rev. Start</td>
                                    <td>Sew Trim Rev. End</td>
                                    <td>Sew. Start</td>
                                    <td>Sew. End</td>
                                    <td>Line Engaged</td>
                                    <td>Sew Prod./Day</td>
                                    <td>To Be End</td>
                                    <td>Early / Late By</td>
                                    <td>Suggestion</td>
                                </tr>
                                <tr>
                                	<td>As Per TNA</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                	<td>Qty. Required</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                	<td>Qty. Available</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                	<td>Qty. Balance</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </table>
                            
                        </td>
                    </tr>
                    
                    
                    
                </table>                
            </div> 
        </td>
    </tr>
</table>
 
 
 </center>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
<script>
//id="common"
/*
setInterval(function(){
		$('.progress').css({
			  
			 'background':'green', 
		});
	 $('.progress').animate({ width: '80%' }, 1500);
	 $('.progress').animate({ width: '0%' }, 1500);
},500)
*/
var fval=0;
var sval=0;
var fcolind=0;
var scolind=0;
var frowind=0;
var srowind=0;
var xpos=0;
var stdid="";
var k=0;
var movementTimer = null;

$('.verticalStripes1').live('mousemove', function(e){  // Scale on mouse move
		if(($(window).scrollTop()*1)<50)
			var toop=$(window).scrollTop()+50;
		else var toop=$(window).scrollTop();
		var leftt=$(window).scrollLeft();
		
		$('#selection_line_vert').css({
			 'left' :  (e.clientX)+1+leftt,
			 'top' :  toop,
			 'display':'block', 
		});
		
		$('#selection_line_hor').css({
			 'top' : ((e.clientY*1)+($(window).scrollTop()*1))+2 ,
			 'left' : leftt,
			 'display':'block', 
		});
		
		clearTimeout(movementTimer);
		movementTimer = setTimeout(function()
		{
			$('#selection_line_hor').css({
				 
				 'display':'none', 
			});
			$('#selection_line_vert').css({
				 'display':'none', 
			});
		}, 1000);
})
 
$('.verticalStripes1').live('mousedown', function(e){  // Context menu on Board TD
	var tid=$(this).attr('id');
	$('#bodycont tr').contextPopup({
          title: 'Planning Tools',
          items: [
            {label:'Order Selection',                 	action:function(e) { context_menu_operation( e, tid, 1, 0 ); } },
			 null, // divider
            {label:'Cut Here',                  		action:function() { alert('Please click on an existing plan.') } },
            {label:'Undo Cut',                  		action:function() { alert('Please click on an existing plan.') } },
            null, // divider
            {label:'Change Date',            			action:function() { alert('Please click on an existing plan.') } },
            {label:'Change Quantity',                   action:function() { alert('Please click on an existing plan.') } }
          ]
        });
		$("#footer").hide(1000);
})

$('.testdiv').live('mousedown', function(e){ // Context menu on Board Bar chart or Plan Div
	var tid=$(this).attr('id');
	if(e.button==2 || e.button==1)
	{
		$('.testdiv').contextPopup({
			  title: 'Planning Tools',
			  items: [
				{label:'Order Selection',                  	action:function() { alert('Please click on blank space.')  } },
				 null, // divider
				{label:'Cut Here',                 			action:function() { context_menu_operation( e, tid, 1, 1 ); } },
				{label:'Undo Cut',               			action:function() { context_menu_operation( e, tid, 2, 1 );  } },
				{label:'Delete Plan',                		action:function() { context_menu_operation( e, tid, 5, 1 );  } },
				null, // divider
				{label:'Change Date',                		action:function() { context_menu_operation( e, tid, 3, 1 );  } },
				{label:'Change Quantity',                   action:function() { context_menu_operation( e, tid, 4, 1 );  } }
				// {label:'Change Quantity',        icon:'',                   action:function() { alert('clicked 5') } }
			  ]
			});
	}
	else
	{
		$( "#footer" ).toggle( "slow", function(   ) {
			//if( $(this) )
			show_information(tid);
		});
		 
		 var wind=($(window).width()-1000)/2;
		 $('#footer').css({
			 'left' :  wind,
			'margin-left' : -wind,
		});
	}
});

function show_information( tid )
{
	$('#common').html( $( "#"+tid ).attr('title'));
	
}
function get_production_days( complx, qnty )
{
	var compl=complx.split("**");
	var app_day=((qnty/compl[1])+2).toFixed(0);
	var toprod=compl[1]*1;
	var k=0;
	var dtarg=compl[1];
	var prt=0;
	for( var j=0; j<app_day; j++ )
	{
		if((qnty*1)<1 ) return k;
		if( (qnty*1)>(dtarg*1) )
		{	
			if( (dtarg*1)<(compl[3]*1) )
			{
				if(j!=0) dtarg=(dtarg*1)+( compl[2]*1 );
				qnty=qnty-dtarg;
				k++;
			}
			else
			{
				qnty=qnty-dtarg;
				k++;
			}
		}
		else
		{
			 prt=( (qnty*10)/compl[3] ).toFixed(0);
			 return k+"."+prt;
		}
	}
}

var off_day_arrayk =new Array();
function append_off_days( start_date, duration )
{
	off_day_arrayk=off_day_array.split(",");
	for(var m=0;m<duration; m++)
	{
		var d=js_date_add( start_date, m );
		var dd=d.split("-");
		
		var dates= dd[2]+"-"+dd[1]+"-"+dd[0];
		
		for( var km=0; km<off_day_arrayk.length; km++)
		{ 
			if( trim(off_day_arrayk[km])==dates) //jQuery.inArray( dates, off_day_arrayk)!=-1)
			{
				 duration++;
			}
		}
	}
	return duration+"__"+dates;
}

function js_date_add( from_date, no_of_days )
{
	from_date = from_date.split(/\D+/);
	from_date = new Date(from_date[0],from_date[1]-1,(parseInt(from_date[2])+(no_of_days*1)));
	var ndateArr = from_date.toString().split(' ');
	var Months = 'Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec';
	//var mon=(parseInt(Months.indexOf(ndateArr[1])/4)+1);
	var adding_date = ndateArr[2]+'-'+strPad((parseInt(Months.indexOf(ndateArr[1])/4)+1),2,"0")+'-'+ndateArr[3];
	return (adding_date);
}

function daysInMonth(month,year) {
    return new Date(year, month, 0).getDate();
}

function strPad(input, length, string) {
    string = string || '0'; input = input + '';
    return input.length >= length ? input : new Array(length - input.length + 1).join(string) + input;
}

function draw_chart( line, stdate, wid, podtls, planqnty )
{
	var ln=line.split("_");
	var sdate=stdate.split("_");
	var widths=wid.split("_");
	var planqty=planqnty.split("_");
	cdate=$('#txt_cdate').val();
	var sd=new Array();
	var podtl_ar=podtls.split("****");
	for(var m=0; m<ln.length; m++)
	{
		var dpart=sdate[m].split(".");
		sd[m]=dpart[0];
		var stdid='tdbody-'+ ln[m]+"-"+sd[m];
		
		var tdate=sd[m].substr(4, 4)+""+sd[m].substr(2, 2)+""+sd[m].substr(0, 2);
		var ptdate=cdate.substr(4, 4)+""+cdate.substr(2, 2)+""+cdate.substr(0, 2);
		if((tdate*1)>=(ptdate*1))
		{
			var offs=get_offset( 'tdbody-'+ ln[m]+"-"+sd[m]);
			var spos=offs.split(",");
			var xpos=spos[0];//(150*1)+(sd[k]*20);
			var ypos=spos[1];//((20*1)+(ln[k]*20);
			var wpart= widths[m].split(".");
			var days_date=append_off_days( sd[m].substr(4, 4)+"-"+sd[m].substr(2, 2)+"-"+sd[m].substr(0, 2), Math.ceil(widths[m]) );
			days_date=days_date.split("__");
			var wp=days_date[0];
			if(wpart[1]*1>0) wp=wp-1;
			
			var dd=js_date_add( sd[m].substr(4, 4)+"-"+sd[m].substr(2, 2)+"-"+sd[m].substr(0, 2), wp );
			var vd=dd.replace('-', ''); var vdt=vd.replace('-', '');
			var offsright=get_offset( 'tdbody-'+ ln[m]+"-"+vdt);
			var offsri=offsright.split(",");
			var ext=0;
			var ext_start=0;
			if((wpart[1]*1)>0)
			{
				if(wpart[1].length==1) wpart[1]=wpart[1]+"0";
				ext= (wpart[1]/100)*30;
			}
			if(dpart[1])
			{
				if(dpart[1].length==1) dpart[1]=dpart[1]+"0";
				ext_start= (dpart[1]/100)*30;
				xpos=(xpos*1)+(ext_start*1);
			}
			var podtl_dtls=podtl_ar[m].split("**");
			
			var width=((offsri[0]-xpos)+(ext*1));
			
			if( ( podtl_dtls[12]*1)==1  )
			{
				var left_color="9C8AE3";
				var $button =$( "#namee_partial" ).clone();
				
			}
			else
			{
				var left_color="0AE7E1";
				var $button =$( "#namee" ).clone();
			}
			eval($('#bodycont').append($button));
			var completed=0;
			var prod_left=0;
			
			completed=(prodcution_data[podtl_dtls[10]]/podtl_dtls[8])*100;
			//alert(completed+"=="+prodcution_data[podtl_dtls[10]])
			prod_left=100-completed;
			$($button).css( {
				'position': 'absolute',
				'left': xpos+'px',
				'top': ypos+'px',
				'width': width+'px',
				'z-index':500,
				'display':'block',
				'background':' -moz-linear-gradient(left, #70BC3D '+completed+'%, #'+left_color+' ' +prod_left+'%)',
			});
			k++;
			
			var comppx=(completed/100)*width;
			
			$($button).attr('completed_px',Math.floor(comppx));
			$($button).attr('completed_qnty', prodcution_data[podtl_dtls[10]]);
			$($button).attr('width_px',width);
			$($button).attr('left_pos',xpos);
			$($button).attr('top_pos',ypos);
			$($button).attr('start_td_id','tdbody-'+ ln[m]+"-"+sd[m]);
			$($button).attr('plan_div_id','mdv'+stdid+k);
			$($button).attr('podtls',podtls);
			
			$($button).attr('id','mdv'+stdid+k);
			
			/*//alert(comp);
			$('#mdv'+stdid+k +' div ').css({
				 'background':'green', 
				 'width': Math.floor(comp)+'%',
			}); */
			if( (completed*1)>0 && (podtl_dtls[12]*1)!=1) $($button).attr('class','testdiv_freeze');
			 
			
			$($button).attr('compid',podtl_dtls[0]);
			$($button).attr('compstart',podtl_dtls[1]);
			$($button).attr('compinc',podtl_dtls[2]);
			$($button).attr('comptarg',podtl_dtls[3]);
			$($button).attr('po_id',podtl_dtls[4]);
			$($button).attr('plan_id',podtl_dtls[5]);
			$($button).attr('line_id',podtl_dtls[6]);
			$($button).attr('start_date',podtl_dtls[7]);
			$($button).attr('plan_qnty',podtl_dtls[8]);
			$($button).attr('duration',wp+"."+wpart[1]);
			$($button).attr('upd_id',podtl_dtls[10]);
			$($button).attr('enddate',days_date[1]);
			$($button).attr('isedited','0');
			$($button).attr('isnew',podtl_dtls[11]);
		}
	}
}

function get_offset( vid )
{
	var offset = $('#'+vid).offset();
	return   offset.left + ", " + offset.top;
}

$('.testdivss').live("dblclick" , function(e) {
	 	var tid =this.id;
		var dt=$(this).position();					
		leftsize=0;
		///var titlear=title.split("__");
		var lpos=((e.clientX*1)+($(window).scrollLeft()*1));
		var leftsize=lpos -$(this).attr('left_pos');
		
		sval=0;
		var rightsize=$(this).attr('width_px')-leftsize;
		var name=$(this).attr('start_td_id').split("x");
        $(this).width( leftsize );
	 	
		$(this).attr('width_px',leftsize);
		 
		var tv=get_starting_td( lpos, $(this).attr('top_pos') );
		var varnid=$('#txt_overlaaped_id').val();
		
		var $button =$( "#namee" ).clone();
		eval($('#bodycont').append($button));
		$($button).css( {
			'position': 'absolute',
			'left': lpos+'px',
			'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
			'width': rightsize+'px',
			'z-index':500,
			'display':'block', 
		});
		k++;
		//$($button).attr('title',rightsize+"__"+lpos+"__"+''+name[0]+"x"+k+"__"+titlear[3]+"__"+tid+"__"+titlear[5]);
		$($button).attr('id','mdv'+name[0]+"x"+k); 
			$($button).attr('width_px',rightsize);
			$($button).attr('left_pos',lpos);
			$($button).attr('top_pos',$(this).attr('top_pos'));
			$($button).attr('start_td_id',varnid);
			$($button).attr('plan_div_id',$(this).attr('plan_div_id')+k);
			$($button).attr('podtls',$($button).attr('podtls'));
			
		fval=0;xpos=0;
		$(this).width( leftsize );
});

$('.testdiv').live("dblclick" , function(e) {
	var tid =this.id;
	var dt=$(this).position();
	
	leftsize=0;
	var lpos=((e.clientX*1)+($(window).scrollLeft()*1));
	var leftsize=lpos -$(this).attr('left_pos');
	 
	var oldwid=$(this).attr('width_px');
	var oldenddate=$(this).attr('enddate');
	
	sval=0;
	var rightsize=$(this).attr('width_px')-leftsize;
	var name=$(this).attr('start_td_id').split("x");
	$(this).width( leftsize );
	 
	$(this).attr('width_px',leftsize);
	$(this).css( {
		'position': 'absolute',
		'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
		'width': leftsize+'px',
		'z-index':500,
		'display':'block', 
		
	});
	$(this).attr('isedited','1');
	var new_old_plan_qnty=($(this).attr('plan_qnty')/oldwid)*leftsize;
	var new_plan_qnty=$(this).attr('plan_qnty')-new_old_plan_qnty;
	 
 	$(this).attr('plan_qnty',new_old_plan_qnty);
	
	// 2nd part of plan after split
	var tv=get_starting_td(lpos*1, ((e.clientY*1)+($(window).scrollTop()*1)) );
	var varnid=$('#txt_overlaaped_id').val();
	//alert(lpos+"=="+$(this).attr('top_pos')+"=="+e.clientX+"=="+e.clientY)
	var vartdate=varnid.split("-");
	
	var new_dur= datediff( $(this).attr('start_date'), vartdate[2].substr(4, 4)+"-"+vartdate[2].substr(2, 2)+"-"+vartdate[2].substr(0, 2));
	
	$(this).attr('duration',new_dur);
	$(this).attr('enddate',vartdate[2].substr(4, 4)+"-"+vartdate[2].substr(2, 2)+"-"+vartdate[2].substr(0, 2));
	
	var $button =$( "#namee" ).clone();
	eval($('#bodycont').append($button));
	$($button).css( {
		'position': 'absolute',
		'left': lpos+'px',
		'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
		'width': rightsize+'px',
		'z-index':500,
		'display':'block', 
	});
	k++;
	//$($button).attr('title',rightsize+"__"+lpos+"__"+''+name[0]+"x"+k+"__"+titlear[3]+"__"+tid+"__"+titlear[5]);
		$($button).attr('completed_px',0);
			$($button).attr('completed_qnty', 0);
			$($button).attr('width_px',rightsize);
			$($button).attr('left_pos',lpos);
			$($button).attr('top_pos',$(this).attr('top_pos'));
			$($button).attr('start_td_id',varnid);
			$($button).attr('plan_div_id',$(this).attr('plan_div_id')+k);
			$($button).attr('podtls',$(this).attr('podtls'));
			
		$($button).attr('compid',$(this).attr('compid'));
			$($button).attr('compstart',$(this).attr('compstart'));
			$($button).attr('compinc',$(this).attr('compinc'));
			$($button).attr('comptarg',$(this).attr('comptarg'));
			$($button).attr('po_id',$(this).attr('po_id'));
			$($button).attr('plan_id',$(this).attr('plan_id'));
			$($button).attr('line_id',$(this).attr('line_id'));
			
			$($button).attr('start_date',vartdate[2].substr(0, 2)+"-"+vartdate[2].substr(2, 2)+"-"+vartdate[2].substr(4, 4));
			$($button).attr('plan_qnty',new_plan_qnty);
			var dd=$($button).attr('start_date').split("-");
			var new_dur= datediff( dd[2]+"-"+dd[1]+"-"+dd[0], oldenddate );
	 
			$($button).attr('duration',new_dur);
			$($button).attr('enddate',oldenddate);
			
			$($button).attr('upd_id',0);
			$($button).attr('isedited','0');
			$($button).attr('isnew',1);
		 	
	fval=0;xpos=0;
							
});

function datediff(start, end )
{
	var diff = new Date(new Date(end) - new Date(start));
	return diff/1000/60/60/24;
}

$('.testdiv_freeze').live("dblclick" , function(e) {
	var tid =this.id;
	var dt=$(this).position();
	
	leftsize=0;
	var lpos=((e.clientX*1)+($(window).scrollLeft()*1));
	var leftsize=lpos -$(this).attr('left_pos');
	if((leftsize*1)<$(this).attr('completed_px')*1)
	{
		alert('You can not change plan of produced quantity');
		return false;
	}
	var oldwid=$(this).attr('width_px');
	var oldenddate=$(this).attr('enddate');
	
	sval=0;
	var rightsize=$(this).attr('width_px')-leftsize;
	var name=$(this).attr('start_td_id').split("x");
	$(this).width( leftsize );
	if( ( $(this).attr('completed_px')*1)<1  )
	{
		var left_color="9C8AE3";
	}
	else
	{
		var left_color="0AE7E1";
	}
	$(this).attr('width_px',leftsize);
	$(this).css( {
		'position': 'absolute',
		'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
		'width': leftsize+'px',
		'z-index':500,
		'display':'block', 
		'background':' -moz-linear-gradient(left, #70BC3D '+$(this).attr('completed_px')+'px, #'+left_color+' ' +(leftsize-$(this).attr('completed_px'))+'px)',
	});
	$(this).attr('isedited','1');
	var new_old_plan_qnty=($(this).attr('plan_qnty')/oldwid)*leftsize;
	var new_plan_qnty=$(this).attr('plan_qnty')-new_old_plan_qnty;
	 
 	$(this).attr('plan_qnty',new_old_plan_qnty);
	
	
	// 2nd part of plan after split
	var tv=get_starting_td(lpos*1, ((e.clientY*1)+($(window).scrollTop()*1)) );
	var varnid=$('#txt_overlaaped_id').val();
	//alert(lpos+"=="+$(this).attr('top_pos')+"=="+e.clientX+"=="+e.clientY)
	var vartdate=varnid.split("-");
	
	var new_dur= datediff( $(this).attr('start_date'), vartdate[2].substr(4, 4)+"-"+vartdate[2].substr(2, 2)+"-"+vartdate[2].substr(0, 2));
	
	$(this).attr('duration',new_dur);
	$(this).attr('enddate',vartdate[2].substr(4, 4)+"-"+vartdate[2].substr(2, 2)+"-"+vartdate[2].substr(0, 2));
	
	var $button =$( "#namee" ).clone();
	eval($('#bodycont').append($button));
	$($button).css( {
		'position': 'absolute',
		'left': lpos+'px',
		'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
		'width': rightsize+'px',
		'z-index':500,
		'display':'block', 
	});
	k++;
	//$($button).attr('title',rightsize+"__"+lpos+"__"+''+name[0]+"x"+k+"__"+titlear[3]+"__"+tid+"__"+titlear[5]);
		$($button).attr('completed_px',0);
			$($button).attr('completed_qnty', 0);
			$($button).attr('width_px',rightsize);
			$($button).attr('left_pos',lpos);
			$($button).attr('top_pos',$(this).attr('top_pos'));
			$($button).attr('start_td_id',varnid);
			$($button).attr('plan_div_id',$(this).attr('plan_div_id')+k);
			$($button).attr('podtls',$(this).attr('podtls'));
			
		$($button).attr('compid',$(this).attr('compid'));
			$($button).attr('compstart',$(this).attr('compstart'));
			$($button).attr('compinc',$(this).attr('compinc'));
			$($button).attr('comptarg',$(this).attr('comptarg'));
			$($button).attr('po_id',$(this).attr('po_id'));
			$($button).attr('plan_id',$(this).attr('plan_id'));
			$($button).attr('line_id',$(this).attr('line_id'));
			
			$($button).attr('start_date',vartdate[2].substr(0, 2)+"-"+vartdate[2].substr(2, 2)+"-"+vartdate[2].substr(4, 4));
			$($button).attr('plan_qnty',new_plan_qnty);
			var dd=$($button).attr('start_date').split("-");
			var new_dur= datediff( dd[2]+"-"+dd[1]+"-"+dd[0], oldenddate );
	 
			$($button).attr('duration',new_dur);
			$($button).attr('enddate',oldenddate);
			
			$($button).attr('upd_id',0);
			$($button).attr('isedited','0');
			$($button).attr('isnew',1);
		 	
	fval=0;xpos=0;
							
});


$('.testdiv').live("mouseover" , function(e) {
	//var wid=$(this).attr('title');
	//var wid=wid.split("__");
	
	$('.testdiv').resizable({
			handles: 'e',
			minWidth: $(this).attr('width_px'),
			maxHeight:15,
			minHeight:15,
			helper: false,
			stop: function(event, ui) {
				var width = $(this).outerWidth();
				 $(this).css( {
								'position': 'absolute',
								'left': $(this).attr('left_pos')+'px',
								'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
								'width': width+'px',
								'z-index':500,
								'display':'block', 
							});
						//	alert($(this).attr('title'));
						//	192__453__tdbody-2-28122014__ 173__mdvtdbody-2-281220148__2**800**100**1200**3769**11**3**28-12-2014.0**5000**5**11**0****2**800**100**1200**3769**11**2**28-12-2014.5**5000**5.5**10**0
							//$(this).attr('title',width+"__"+wid[1]+"__"+wid[2]+"__"+wid[3]+"__"+wid[4]+"__"+wid[5]);
							
							var dur=$(this).attr('duration');
							var stdate=$(this).attr('start_date').split(".");
							var std=stdate[0].split("-");
							var newdur=(dur/$(this).attr('width_px'))*width;
							newdur=newdur.toFixed(2);
							newdur=newdur.split(".");
							
							$(this).attr('isedited','1'); 
							var newdate=js_date_add( std[2]+"-"+stdate[1]+"-"+stdate[0], newdur[0] )+"."+Math.ceil(newdur[1]);
							$(this).attr('enddate',newdate);
							$(this).attr('duration',newdur[0]+"."+Math.ceil(newdur[1]));
							
							$(this).attr('width_px',width);
							 
			
			}
	 });
});
  
$('.testdiv').live("mouseenter" , function(e) {
	var bwid=$('#bodycont').width();
	var bhet=$('#bodycont').height();
	
	$( ".testdiv" ).draggable(
						 {
							 //containment: "verticalStripes1",
							 containment: [ 200, 100, bwid, bhet ],
							// Find original position of dragged box.
							start: function(event, ui) {
								// Show start dragged position of box.
								///var Startpos = $(this).position();
								$(this).removeAttr('class');
								$(this).attr('class','now_moving');
								//$('#display_pos').html(Startpos);
								
							},
							// Find position where box is dropped.
							stop: function(event, ui) {
								$(this).removeAttr('class');
								$(this).attr('class','testdiv');
								var Stoppos = $(this).position();
								//var el=document.elementFromPoint(Stoppos.left, Stoppos.top) ;
								
								//$('#display_pos').html( 'Left:'+Stoppos.left + ' Right:' + $(this).width() +"id: --"+ $(el).attr('id') );
								
							//	var prev=$(this).attr('title');
							//	var p=prev.split("__");
								//var rgt=(Stoppos.left*1)+(p[0]*1);
								if( check_overlapping( $(this).attr('id') )==false)
								{
									//	var el=document.elementFromPoint(Stoppos.left, Stoppos.top) ;
									//var el = document.elementFromPoint(Stoppos.left, Stoppos.top);
	 								//$('#txt_overlaaped_id').val('');
									var tv=get_starting_td( Stoppos.left, Stoppos.top );
									var varnid=$('#txt_overlaaped_id').val();
									
			
									if(varnid!=''){ var offset = $('#'+varnid).offset(); vtop=offset.top; } else vtop=Stoppos.top;
									$(this).css( {
										'position': 'absolute',
										'left': Stoppos.left+'px',
										'top': vtop+'px', //$(this).parent().offset().top
										'width': $(this).attr('width_px')+'px',
										'z-index':500,
										'display':'block', 
									});
									//$(this).attr('title',p[0]+"__"+Stoppos.left+"__"+p[2]+"__"+vtop+"__"+p[4]+"__"+p[5]);
									//tdbody-3-11032015
									var frac=Stoppos.left-offset.left;
									frac=(10/30)*frac;
									//alert(frac);
									var vid=varnid.split("-");
									//$(this).attr('line_id',podtl_dtls[6]);
									$(this).attr('isedited','1');
									$(this).attr('line_id',vid[1]);
									$(this).attr('start_date',vid[2].substr(0, 2)+"-"+vid[2].substr(2, 2)+"-"+vid[2].substr(4, 4)+"."+Math.ceil(frac));
									
									$(this).attr('width_px',$(this).attr('width_px'));
									$(this).attr('left_pos',Stoppos.left);
									$(this).attr('top_pos',vtop);
									$(this).attr('start_td_id',varnid);
									$(this).attr('plan_div_id',$(this).attr('plan_div_id'));
									$(this).attr('podtls',$(this).attr('podtls'));
			
								}
								else
								{
									$(this).css( {
										'position': 'absolute',
										'left': $(this).attr('left_pos')+'px',
										'top': $(this).attr('top_pos')+'px', //$(this).parent().offset().top
										'width': $(this).attr('width_px')+'px',
										'z-index':500,
										'display':'block', 
									});
									//$(this).attr('title', prev);
								}
							}
						});
						 
 });

function get_starting_td( pleft, ptop )
{
	var ft=false;
	//alert(pleft+"=="+ptop)
	if( pleft<180 ) return false;
	if( ptop<80 ) return false;
	$('.verticalStripes1').each(function(index, element) {
        var offs=get_offset( $(this).attr('id') );
		var off=offs.split(",");
		var pwdth=(off[0]*1)+30;
		var phgt=(off[1]*1)+25;
		
		if( (pleft*1)>=(off[0]*1) && (pleft*1)<= (pwdth*1) )
		{
			//alert(phgt+'asdasd--'+ptop+'=='+off[1])
			if( (ptop*1)>(off[1]*1) && (ptop*1)<(phgt*1) )
			{
				$('#txt_overlaaped_id').val($(this).attr('id'));
				ft=true;
				//alert('asdasd--'+$(this).attr('id'))
			}
				 //alert('asdasd--'+$(this).attr('id'))
		}
		 
		if( ft==true )
		{
			
			return false;
		}
		//return ft;
		//return ft;
    });
	//return ft;
}

function check_overlapping( id )
{
	var dElem=$('#'+id);
	var doffset=dElem.offset();
	var dLeft=doffset.left;
	var dRight=dElem.width()+dLeft;
	var dTop=doffset.top;
	var ft=false;
	$( "#plan_container .testdiv" ).each(function() {
		var cElem=$('#'+$(this).attr('id'));
		var coffset=cElem.offset();
		var cLeft=coffset.left;
		var cRight=cElem.width()+cLeft;
		var cTop=coffset.top;
		if( id!=$(this).attr('id'))
		{
			ft= ( ( (dRight >= cLeft) && (dLeft <= cRight) ) && ( ((dTop + 15) >= cTop) && (dTop <= (cTop + 15)) ) );
		 	if(ft==true) return ft;
			//alert(ft)
		}
	});
	return ft;
}

</script>

</html>

 