<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
 
include('../../../includes/common.php');

$permission = $_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }

if ($_SESSION['logic_erp']["data_level_secured"]==1)
{
	if($_SESSION['logic_erp']["buyer_id"]!=0) $buyer_cond=" and id in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_cond="";
	if($_SESSION['logic_erp']["company_id"]!=0) $company_cond=" and id in (".$_SESSION['logic_erp']["company_id"].")"; else $company_cond="";
}
else
{
	$buyer_cond="";	$company_cond="";
}


if ($action=="load_drop_down_report_module")
{
	//echo $data;
	if($data==2) //Module ID---Merchandising
	{
	$report_format_name="1,2,3,4,5,6,7,8,9,10,11,12,15,16,17"; //Menu ID
	//echo $report_format_name;	
	}
	else if($data==11) //Module ID---management Report
	{
	$report_format_name="18"; //Menu ID	
	}
	else 
	{
	$report_format_name="0";	
	}
	//echo $report_format_name;
	
	/*else if($data==6)
	{
	$report_format_name="11";	
	}
	else if($data==11)
	{
	$report_format_name="11,12";	
	}*/
	
	echo create_drop_down( "cbo_report_name", 182, $report_name,"", 1, "--- Select Report ---", $selected, "load_drop_down( 'requires/report_settings_controller', this.value, 'load_drop_down_report_name', 'report_td' );get_php_form_data( this.value, 'eval_multi_select', 'requires/report_settings_controller' );","",$report_format_name );
}

if ($action=="load_drop_down_report_name")
{
	
	//echo $data;
	if($data==1) // Menu ID---- Main Fabric Booking	
	{
	$report_format_id="1,2,3,4,5,6,7,28"; 

	}
	else if($data==2) //Short Fabric Booking
	{
	$report_format_id="8,9,10";	
	}
	else if($data==5) //Multiple Order Wise Trims Booking
	{
	$report_format_id="13,14,15,16";	
	}
	else if($data==6) //Country and Order Wise Trims Booking
	{
	$report_format_id="17,18,19";	
	}
	else if($data==11) //Fabric Service Booking
	{
		
	$report_format_id="11,12";	
	}
	else if($data==15) //Short Trims Booking
	{
		
	$report_format_id="20";	
	}
	else if($data==16) //Sample Trims Booking With Order
	{
		
	$report_format_id="21";	
	}
	else if($data==17) //Sample Trims Booking Without Order
	{
		
	$report_format_id="22";	
	}
	else if($data==18) //Order Wise Budget Report
	{
		
	$report_format_id="23,24,25,26,27";	
	}
	else
	{
		$report_format_id="0";	
	}
	
	
	
	echo create_drop_down( "cbo_format_name", 182, $report_format,"", 0, "--- Select Report ---", $selected, "","",$report_format_id );
}
if ($action=="eval_multi_select")
{
 	echo "set_multiselect('cbo_format_name','0','0','','0');\n";
	exit();
}


if ($action=="get_page_url")
{
	
	echo return_field_value( "f_location", "main_menu", "m_menu_id='$data'" );
	//echo "sds";
}

if ($action=="save_update_delete")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if($operation==0)  // Insert Here
	{ 
	
/*	 echo   "select template_id from lib_report_template where template_name=".trim($txt_template_name)." and status_active=1";die;
		$templateArray=sql_select( "select template_id from lib_report_template where template_name=".trim($txt_template_name)." and status_active=1" );
		
		if(count($templateArray)>0)
		{
			$template_id=$templateArray[0];
		}
		else
		{
			$template_id=return_next_id("template_id", "lib_report_template",1);
		}*/
		
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		
		if (is_duplicate_field( "template_name", "lib_report_template", "template_name=$cbo_company_id  and module_id=$cbo_module_name and report_id=$cbo_report_name  and is_deleted=0" ) == 1)
		{
			echo "11**0"; die;
		}
		$cbo_format_name=str_replace("'","",$cbo_format_name);
		$data_array="";
		$field_array="id, template_name,module_id,report_id, format_id,inserted_by, insert_date, status_active, is_deleted";
		
		$id=return_next_id( "id", "lib_report_template", 1 );
		$data_array="(".$id.",".$cbo_company_id.",".$cbo_module_name.",".$cbo_report_name.",'".$cbo_format_name."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',".$cbo_status.",0)";     
		
		//echo "insert into lib_report_template($field_array) values".$data_array;die;
		$rID=sql_insert("lib_report_template",$field_array,$data_array,1);

		if($db_type==0)
		{
			if($rID)
			{
				mysql_query("COMMIT");
				echo "0**".$id."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."**".str_replace("'","",$cbo_format_name)."";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**".$id."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."**".str_replace("'","",$cbo_format_name)."";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rID )
			    {
					oci_commit($con);   
					echo "0**".$id."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."";
				}
				else{
					oci_rollback($con);
				    echo "5**".$id."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."";
				}
		}
		disconnect($con);
		die;
	}
	else if($operation==1)   // Update Here
	{
       $con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array="template_name*module_id*report_id*format_id*updated_by*update_date*status_active*is_deleted";
		if($update_id!="")
		{
			if (is_duplicate_field( "template_name", "lib_report_template", " id!=$update_id and template_name=$cbo_company_id  and module_id=$cbo_module_name and report_id=$cbo_report_name  and is_deleted=0" ) == 1)
			{
				echo "11**0"; die;
			}
			$data_array="".$cbo_company_id."*".$cbo_module_name."*".$cbo_report_name."*".$cbo_format_name."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".$cbo_status."*0";
		}
		if($update_id=="")
		{
			if (is_duplicate_field( "template_name", "lib_report_template", "  template_name=$cbo_company_id  and module_id=$cbo_module_name and report_id=$cbo_report_name  and is_deleted=0" ) == 1)
			{
				echo "11**0"; die;
			}
			$data_array="".$cbo_company_id."*".$cbo_module_name."*".$cbo_report_name."*".$cbo_format_name."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".$cbo_status."*0";
		}
		
		$rID=sql_update("lib_report_template",$field_array,$data_array,"id",$update_id,1);
		//echo $rID;die;
		if($db_type==0)
		{
			if($rID)
			{
				mysql_query("COMMIT");
				//echo "1**".str_replace("'","",$update_id)."**0";
				echo "1**".str_replace("'","",$update_id)."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."**".str_replace("'","",$cbo_format_name)."";

			}
			else
			{
				mysql_query("ROLLBACK"); 
			//	echo "6**".str_replace("'","",$update_id)."**1";
				echo "6**".str_replace("'","",$update_id)."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."**".str_replace("'","",$cbo_format_name)."";

			}
		}

		if($db_type==2 || $db_type==1 )
		{
			if($rID )
			    {
					oci_commit($con);   
				echo "1**".str_replace("'","",$update_id)."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."**".str_replace("'","",$cbo_format_name)."";
				}
				else{
					oci_rollback($con);
				echo "6**".str_replace("'","",$update_id)."**".str_replace("'","",$cbo_company_id)."**".str_replace("'","",$cbo_module_name)."**".str_replace("'","",$cbo_format_name)."";
				}
		}
		disconnect($con);
		die;
	}
	else if($operation==2)//Delete here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array="updated_by*update_date*status_active*is_deleted";
		$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
		$rID=sql_delete("lib_report_template",$field_array,$data_array,"id","".$update_id."",1);
		if($db_type==0)
		{
			if($rID )
			{
				mysql_query("COMMIT");
				echo "2**".str_replace("'","",$update_id)."**".str_replace("'","",$cbo_company_id)."";  
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "7**".str_replace("'","",$update_id)."**".str_replace("'","",$cbo_company_id)."";
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if($rID)
			{
				oci_commit($con); 
				echo "2**".str_replace("'","",$update_id)."**0";
			}
			else
			{ 
			    oci_rollback($con);
				echo "7**".str_replace("'","",$update_id)."**1";
			}
		}
		disconnect($con);
		die;
	}
		
}

if($action=="load_drop_down_report_list_view")
{
	$sql="select id, template_name, module_id, report_id, format_id, status_active from lib_report_template where template_name='$data' and is_deleted=0 and status_active=1";
	$module_lib=return_library_array("select m_mod_id, main_module from main_module",'m_mod_id','main_module');
	//$menu_lib=return_library_array( "select m_menu_id, menu_name from main_menu",'m_menu_id','menu_name');
	$company_id=return_library_array( "select id, company_name from lib_company",'id','company_name');
	//$report_name=array(1=>"Main Fabric Booking",2=>"Short Fabric Booking",3=>"Sample Fabric Booking -With order",4=>"Sample Fabric Booking -Without order",5=>"Multiple Order Wise Trims Booking",6=>"Service Booking For Knitting",7=>"Yarn Dyeing Work Order",8=>"Yarn Dyeing Work Order Without Order",9=>"Embellishment Work Order",10=>"Service Booking For AOP");
	/*$tmpl=array();
	for($i=1; $i<11; $i++)
	{
		$tmpl[$i]="Template- ".$i;
	}*/
	 	$arr=array(0=>$company_id,1=>$module_lib,2=>$report_name,3=>$report_format,4=>$row_status);
				
	echo create_list_view("list_view", "Company Name,Module Name,Report Name,Report Format,Status", "100,100,100,100,60","550","240",0, $sql , "get_php_form_data", "id", "'load_php_data_to_form'", 1, "template_name,module_id,report_id,format_id,status_active",$arr, "template_name,module_id,report_id,format_id,status_active", "requires/report_settings_controller",'','0,0,0,0,0') ;
}

if($action=="report_settings")
{
	 $sql="select id, template_id, template_name, module_id, report_id, format_id, status_active from lib_report_template where template_name='$data' and is_deleted=0";
		
	$module_lib=return_library_array("select m_mod_id, main_module from main_module",'m_mod_id','main_module');
	//$menu_lib=return_library_array( "select m_menu_id, menu_name from main_menu",'m_menu_id','menu_name');
	$company_id=return_library_array( "select id, company_name from lib_company",'id','company_name');
	//$report_name=array(1=>"Main Fabric Booking",2=>"Short Fabric Booking",3=>"Sample Fabric Booking -With order",4=>"Sample Fabric Booking -Without order",5=>"Multiple Order Wise Trims Booking",6=>"Service Booking For Knitting",7=>"Yarn Dyeing Work Order",8=>"Yarn Dyeing Work Order Without Order",9=>"Embellishment Work Order",10=>"Service Booking For AOP");
	/*$tmpl=array();
	for($i=1; $i<11; $i++)
	{
		$tmpl[$i]="Template- ".$i;
	}*/
	 	$arr=array(0=>$company_id,1=>$module_lib,2=>$report_name,3=>$report_format,4=>$row_status);
				
	echo create_list_view("list_view", "Company Name,Module Name,Report Name,Report Format,Status", "100,100,100,100,60","550","240",0, $sql , "get_php_form_data", "id", "'load_php_data_to_form'", 1, "template_name,module_id,report_id,format_id,status_active", $arr , "template_name,module_id,report_id,format_id,status_active", "requires/report_settings_controller",'','0,0,0,0,0') ;
}

if ($action=="load_php_data_to_form")
{
	$nameArray=sql_select( "select id, template_id, template_name, module_id,report_id, format_id, status_active from lib_report_template where id='$data' and status_active=1 ");
	foreach ($nameArray as $inf)
	{
		echo "document.getElementById('cbo_company_id').value = '".($inf[csf("template_name")])."';\n"; 
		echo "document.getElementById('cbo_module_name').value = '".($inf[csf("module_id")])."';\n"; 
		echo "document.getElementById('cbo_report_name').value  = '".($inf[csf("report_id")])."';\n"; 
		//echo "load_drop_down( 'requires/report_settings_controller', document.getElementById('cbo_module_name').value, 'load_drop_down_report_name', 'report_td');\n";   
		echo "load_drop_down( 'requires/report_settings_controller', document.getElementById('cbo_report_name').value, 'load_drop_down_report_name', 'report_td');get_php_form_data(this.value, 'eval_multi_select', 'requires/report_settings_controller' );\n";   
	
		
		echo "document.getElementById('cbo_status').value  = '".($inf[csf("status_active")])."';\n"; 
		echo "document.getElementById('update_id').value  = '".($inf[csf("id")])."';\n"; 
		
		echo "document.getElementById('cbo_format_name').value  = '".($inf[csf("format_id")])."';\n"; 
		//echo "set_multiselect('cbo_format_name','','1','".$inf[csf("format_id")]."','0');\n";
		echo "set_multiselect('cbo_format_name','0','1','".$inf[csf('format_id')]."','0');\n";
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_report_settings',1);\n"; 
		
		//get_php_form_data( this.value, 'eval_multi_select', 'requires/report_settings_controller' );
		  
 
	}
}
if($action=="report_settings_popup")
{
	 echo load_html_head_contents("Report Settings Info","../../../", 1, 1, $unicode);
	?>
     
	<script>
		function js_set_value(val)
		{
			var val=val.split("_");
			$('#id_field').val(val[0]);
			$('#name_field').val(val[1]);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:530px;">
	<form name="searchscfrm"  id="searchscfrm">
		<fieldset style="width:100%;">
            <legend>Enter search words</legend>           
            	<table cellpadding="0" cellspacing="0" width="450" class="rpt_table">
                	<thead>
                    	<th>Template Name</th>
                        <th>
                        	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="name_field" id="name_field" value="" />
                        </th>
                    </thead>
                    <tr class="general">
                        <td> 
                             <input type="text" name="txt_template_name" id="txt_template_name" class="text_boxes" style="width:150px">
                        </td>
                         <td>
                 		  	<input type="button" id="search_button" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_template_name').value, 'create_popup_list_view', 'search_div', 'report_settings_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />
                         </td>
					</tr>
               </table>
               <table width="450" style="margin-top:5px" align="center">
					<tr>
                    	<td colspan="2" id="search_div" align="center"></td>
                    </tr>
                </table> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
 
}
if($action=="create_popup_list_view")
{
	
	if($data=="0") $data="%%"; else $data="%".trim($data)."%";

	$sql="select template_id, template_name from lib_report_template where template_name like '$data' and is_deleted=0 ";
	//echo $sql;	
	echo create_list_view("list_view", "Template Id,Template Name", "130,250","450","240",0, $sql , "js_set_value", "template_id,template_name", "", 1, "0,0", $arr , "template_id,template_name", "",'','0,0') ;
	
}
?>