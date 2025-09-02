<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

           //-------------------START ACCOUNT CODE SEARCH----------------------------------------
if($action=="chart_of_account_company")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1,$unicode,1);
	extract($_REQUEST);
	?>
	<script>
	var selected_id = new Array, selected_name = new Array(); selected_attach_id = new Array();
		
		function check_all_data()
		{
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 1;

			for( var i = 1; i <= tbl_row_count; i++ )
			{
				$('#tr_'+i).trigger('click'); 
			}
		}

		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}

		function js_set_value( str ) 
		{

			if (str!="") str=str.split("_");
			if( jQuery.inArray( str[3], selected_attach_id ) != -1 || selected_attach_id.length<1)
			{
				toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFCC' );
				
				if( jQuery.inArray( str[1], selected_id ) == -1 ) {
					selected_id.push( str[1] );
					selected_name.push( str[2] );
					selected_attach_id.push( str[3] );
				}
				else
				{
					for( var i = 0; i < selected_id.length; i++ )
					{
						if( selected_id[i] == str[1] ) break;
					}
					selected_id.splice( i, 1 );
					selected_name.splice( i, 1 );
					selected_attach_id.splice( i, 1 );
				}
				var id = name = attach_id = '';
				for( var i = 0; i < selected_id.length; i++ ) {
					id += selected_id[i] + ',';
					name += selected_name[i] + '*';
					attach_id += selected_attach_id[i] + ',';
				}
				id = id.substr( 0, id.length - 1 );
				name = name.substr( 0, name.length - 1 );
				attach_id = attach_id.substr( 0, attach_id.length - 1 );
				
				$('#txt_selected_id').val( id );
				$('#txt_selected').val( name );
				$('#txt_attach_id').val( attach_id );
			}
		}
		
	</script>
	</head> 
	<input type="hidden" name="txt_selected_id" id="txt_selected_id"/>
    <input type="hidden" name="txt_selected" id="txt_selected"/>
    <input type="hidden" name="txt_attach_id" id="txt_attach_id"/>
	</html>	
	<?
				 //-------------------START POP UP LIST VIEW & INSERT IN ACCOUNT CODE ----------------------------------------
		 $sql="SELECT id, company_name,ac_code_length  FROM lib_company comp  WHERE  status_active=1 AND  is_deleted=0 $company_cond  order by company_name";	
			//$arr=array (3=>$accounts_main_group);
			echo  create_list_view ( "list_view", "Company Name,Code Length", "200,120","300","270",0, $sql, "js_set_value", "id,company_name,ac_code_length","", 1, "0,0,0,0", $arr , "company_name,ac_code_length", "chart_of_account_controller",'setFilterGrid("list_view",-1);','0,0,0,0',0,1 ) ;
			
}

if($action=="chart_of_account_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1,$unicode,1);
	extract($_REQUEST);
?>
<script>
function js_set_value(id)
	{
		document.getElementById('id_field').value=id;
		parent.emailwindow.hide();
	}
</script>
</head> 
<input type="hidden" name="id_field" id="id_field"/>
</html>	
<?
			 //-------------------START POP UP LIST VIEW & INSERT IN ACCOUNT CODE ----------------------------------------
	 $sql="SELECT b.id,a.main_group,a.sub_group,b.ac_code,b.ac_description  FROM lib_account_group a,ac_coa_mst b WHERE a.id=b.ac_subgroup_id AND a.status_active=1 AND a.is_deleted=0  AND b.is_deleted=0 order by b.ac_code";	
		$arr=array (3=>$accounts_main_group);
		echo  create_list_view ( "list_view", "A/C Code,A/C Description,Sub Group,Main Group", "100,180,200,150","700","270",0, $sql, "js_set_value", "id","", 1, "0,0,0,main_group", $arr , "ac_code,ac_description,sub_group,main_group", "chart_of_account_controller",'setFilterGrid("list_view",-1);','0,0,0,0' ) ;
}

if ($action=="load_php_data_form_accode")
{
	$sql="SELECT id, company_name,ac_code_length  FROM lib_company  WHERE  status_active=1 AND  is_deleted=0  order by company_name";	
	$company_details= return_library_array( $sql, "id", "company_name"  );
	
	$userArray=sql_select("SELECT id,company_id,restricted_user_id,ac_subgroup_id,ac_code,ac_description,control_ac_id,currency_id,income_summery_ac,original_depriciation_ac,costcenter_based FROM ac_coa_mst  WHERE id='$data'");
	foreach ($userArray as $inf)
	{
		echo "document.getElementById('ac_code').value 					= '".($inf[csf("ac_code")])."';\n";
		$comp=explode(",",$inf[csf("company_id")]);
		foreach($comp as $key)
		{
			if($company_namee=="")$company_namee = $company_details[$key]; else $company_namee .= ",".$company_details[$key];
		}
		echo "document.getElementById('selected_company_id').value 			= '".$inf[csf("company_id")]."';\n";
		echo "document.getElementById('cbo_applied_for').value 			= '".$company_namee."';\n";
		echo "document.getElementById('cbo_sub_group').value 			= '".($inf[csf("ac_subgroup_id")])."';\n";
		echo "document.getElementById('txt_ac_code').value 				= '".($inf[csf("ac_code")])."';\n";
		echo "document.getElementById('txt_ac_description').value 		= '".($inf[csf("ac_description")])."';\n";
		echo "document.getElementById('cbo_control_ac').value 			= '".($inf[csf("control_ac_id")])."';\n";
		echo "document.getElementById('cbo_currency_name').value 		= '".($inf[csf("currency_id")])."';\n";
		echo "document.getElementById('cbo_restricted_user').value 		= '".$restricted_user[$inf[csf("restricted_user_id")]]."';\n";
		echo "document.getElementById('cbo_income_sum_ac').value 		= '".($inf[csf("income_summery_ac")])."';\n";
		echo "document.getElementById('cbo_origin_depri_ac').value 		= '".($inf[csf("original_depriciation_ac")])."';\n";
		echo "document.getElementById('cbo_cost_center_based').value 	= '".($inf[csf("costcenter_based")])."';\n";		
		echo "document.getElementById('cbo_status').value 				= '".($inf[csf("status_active")])."';\n";
		echo "document.getElementById('update_id').value  				= '".($inf[csf("id")])."';\n"; 
		echo "set_button_status(1,'".$_SESSION['page_permission']."','fnc_chart_of_ac',1);\n";
		
		if($inf[csf("statement_type")]==1)
		{
			echo "document.getElementById('cbo_income_sum_ac').disabled=true;\n";
			echo "document.getElementById('cbo_income_sum_ac').value=0;\n";
		}
		else
			echo "document.getElementById('cbo_income_sum_ac').disabled=false;\n";
		
		if($data==25)
			echo "document.getElementById('cbo_origin_depri_ac').disabled=false;\n";
		else
		{
			echo "document.getElementById('cbo_origin_depri_ac').disabled=true;\n";
			echo "document.getElementById('cbo_origin_depri_ac').value=0;\n";
		}
		echo "set_multiselect('cbo_restricted_user','0','1','".($inf[csf("restricted_user_id")])."','__populate_sub_group_info__requires/chart_of_account_controller');\n";
	}
}
	

if ($action=="populate_sub_group_info")
{
	$userArray=sql_select("select statement_type,sub_group,account_type,main_group from lib_account_group  where id= '$data' and is_deleted=0 and status_active=1");
	foreach ($userArray as $inf)
	{
		echo "document.getElementById('txt_statement_type').value 		='".$accounts_statement_type[$inf[csf("statement_type")]]."';\n";
		echo "document.getElementById('txt_main_group').value 			='".$accounts_main_group[$inf[csf("main_group")]]."';\n";
		echo "document.getElementById('txt_normal_balance').value 		='".$accounts_account_type[$inf[csf("account_type")]]."';\n";
		if($inf[csf("statement_type")]==1)
		{
			echo "document.getElementById('cbo_income_sum_ac').disabled=true;\n";
			echo "document.getElementById('cbo_income_sum_ac').value=0;\n";
		}
		else
			echo "document.getElementById('cbo_income_sum_ac').disabled=false;\n";
		if($data==25)
			echo "document.getElementById('cbo_origin_depri_ac').disabled=false;\n";
		else
		{
			echo "document.getElementById('cbo_origin_depri_ac').disabled=true;\n";
			echo "document.getElementById('cbo_origin_depri_ac').value=0;\n";
		}
	}
}

if ($action=="sub_ac_head_list_view")
{
	if ($data!=0 || $data!="") $ac_code="ac_code='$data'"; else { echo "Account code is not set."; die; }
	echo  create_list_view("list_view","A/C sub Code,A/C Description","200,200","500","200",0,"select id,ac_dtls_code,description from ac_coa_dtls where $ac_code","get_php_form_data","id", "'load_php_data_to_form'",1,"0,0", $arr ,"ac_dtls_code,description","requires/chart_of_account_controller",'setFilterGrid("list_view",-1);','0,0') ;
}
																																																				
if ($action=="load_php_data_to_form")
{
	$nameArray=sql_select("select id,ac_dtls_code,description,mst_id from ac_coa_dtls where id='$data'");
	foreach ($nameArray as $inf)
	{
		echo "document.getElementById('txt_code_dtls').value       = '".($inf[csf("ac_dtls_code")])."';\n";    
		echo "document.getElementById('txt_description').value     = '".($inf[csf("description")])."';\n";
		//echo "document.getElementById('update_id').value  		   = '".($inf[csf("id")])."';\n"; 
		echo "document.getElementById('update_id_dtls').value  		   = '".($inf[csf("id")])."';\n"; 
		
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_sub_ac_head',2);\n";  
	}
}
  			// Insert Here==================================================
			
if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));  
	
	if ($operation==0)  
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		//==================== Insert in to first table or ac_coa_mst =========================
		$id=return_next_id( "id", "ac_coa_mst", 1 ); 
		$field_array="id,company_id,restricted_user_id,ac_subgroup_id,ac_code,ac_description,control_ac_id,ac_nature_id,inter_company_ac_with,currency_id,original_depriciation_ac,income_summery_ac,costcenter_based,inserted_by,insert_date,status_active,is_deleted";
		$data_array="(".$id.",".$cbo_applied_for.",".$cbo_restricted_user.",".$cbo_sub_group.",".$txt_ac_code.",".$txt_ac_description.",".$cbo_control_ac.",".$cbo_ac_nature.",".$cbo_intercompany_ac.",".$cbo_currency_name.",".$cbo_origin_depri_ac.",".$cbo_income_sum_ac.",".$cbo_cost_center_based.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',".$cbo_status.",0)";
		//echo "insert into ac_coa_mst (".$field_array.") values ".$data_array;die;
		 $rID1=sql_insert("ac_coa_mst",$field_array,$data_array,0);
		//check_table_status( $_SESSION['menu_id'],0);

		//====================Insert in to ac_coa_applicable_company=========================
			$data_array1="";
			$applied_for=explode(',',str_replace("'","",$cbo_applied_for));
			for($i=0; $i<count($applied_for); $i++)
			{
				if($id_coa_applicable_for=="") $id_coa_applicable_for=return_next_id( "id", "ac_coa_applicable_company", 1 ); else $id_coa_applicable_for=$id_coa_applicable_for+1;
				if($i==0) $add_comma=""; else $add_comma=",";
				$data_array1.="$add_comma(".$id_coa_applicable_for.",".$id.",".$applied_for[$i].")";
			}
			$field_array1="id,mst_id,company_id";
			//echo "insert into ac_coa_applicable_company (".$field_array1.") values ".$data_array1;die;
			$rID2=sql_insert("ac_coa_applicable_company",$field_array1,$data_array1,0);
		//====================Insert in to ac_coa_restricted_user=========================
			$data_array2="";
			$restricted_user=explode(',',str_replace("'","",$cbo_restricted_user));
			for($i=0; $i<count($restricted_user); $i++)
			{
				if($id_coa_restricted_user=="") $id_coa_restricted_user=return_next_id( "id", "ac_coa_restricted_user", 1 ); else $id_coa_restricted_user=$id_coa_restricted_user+1;
				if($i==0) $add_comma=""; else $add_comma=",";
				$data_array2.="$add_comma(".$id_coa_restricted_user.",".$id.",".$restricted_user[$i].")";
			}
			$field_array2="id,mst_id,user_id";
		//echo "insert into ac_coa_restricted_user (".$field_array2.") values ".$data_array2;die;
			$rID3=sql_insert("ac_coa_restricted_user",$field_array2,$data_array2,0);
			
		//====================Insert in to ac_coa_period_dtls=========================
		$year_id=sql_select( "select id from lib_ac_period_mst where is_locked=0 and status_active=1 and is_deleted=0" );
		foreach($year_id as $yid)
		{
			$data_array3="";
			$applied_for=explode(',',str_replace("'","",$cbo_applied_for));
			for($i=0; $i<count($applied_for); $i++)
			{
				if($period_id=="") $period_id=return_next_id( "id", "ac_coa_period_dtls", 1 ); else $period_id=$period_id+1;
				if($i==0) $add_comma=""; else $add_comma=",";
				$data_array3.="$add_comma(".$period_id.",".$txt_ac_code.",".$applied_for[$i].",".$yid[id].")";
			}
		}
			$field_array3="id,ac_code,company_id,year_id";
			//echo "insert into ac_coa_period_dtls (".$field_array3.") values ".$data_array3;die;
			$rID4=sql_insert("ac_coa_period_dtls",$field_array3,$data_array3,1);
		
			if($db_type==0)
			{
				if( $rID1 && $rID2 && $rID3 && $rID4  ){
					mysql_query("COMMIT");  
					echo "0**".str_replace("'", '', $txt_ac_code)."**".$id;
				}
				else{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'", '', $txt_ac_code)."**".$id;
				}
			}
			disconnect($con);
			die;
	}

	else if ($operation==1)   // Update Here==========================================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		$field_array="company_id*restricted_user_id*ac_subgroup_id*ac_code*ac_description*control_ac_id*ac_nature_id*inter_company_ac_with*currency_id*original_depriciation_ac*income_summery_ac*costcenter_based*updated_by*update_date*status_active*is_deleted";
				
		$data_array="".$cbo_applied_for."*".$cbo_restricted_user."*".$cbo_sub_group."*".$txt_ac_code."*".$txt_ac_description."*".$cbo_control_ac."*".$cbo_ac_nature."*".$cbo_intercompany_ac."*".$cbo_currency_name."*".$cbo_origin_depri_ac."*".$cbo_income_sum_ac."*".$cbo_cost_center_based."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".$cbo_status."*'0'";
		$rID=sql_update("ac_coa_mst",$field_array,$data_array,"id","".$update_id."",1);
		//$rID=execute_query( "delete from ac_coa_applicable_company where  mst_id = $update_id",0);
		//$rID=execute_query( "delete from ac_coa_restricted_user where  mst_id = $update_id",0);
		
		if($db_type==0)
			{
				if($rID ){
					mysql_query("COMMIT");  
					echo "1**".str_replace("'", '', $txt_ac_code)."**".str_replace("'", '', $update_id);
				}
				else{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'", '', $txt_ac_code)."**".str_replace("'", '', $update_id);
				}
			}
				disconnect($con);
				if($db_type==2 || $db_type==1 )
				{
				echo "1**".$rID;
				}
			}
	}  
 			//-------------------START Sub Account Head & ac_coa_dtls----------------------------------------
if ($action=="save_update_delete_dtls")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));  
	
	if ($operation==0)  // Insert Here==================================================
	{
		if (is_duplicate_field( "ac_dtls_code", "ac_coa_dtls", " mst_id=$update_id and ac_code=$txt_ac_code and description=$txt_description")==1)
		{
			echo "11**0"; 
			die;			
		}
		else
		{
			
			$con = connect();
			if($db_type==0)
			{
				mysql_query("BEGIN");
			}
			$dtls_id=return_next_id( "id", "ac_coa_dtls",1); 
			
			$field_array="id,mst_id,ac_code,ac_dtls_code,description";
			
			$coa_dtls_code_return = sql_select( "select ac_dtls_code from ac_coa_dtls where ac_code=$txt_ac_code order by CAST(ac_dtls_code AS SIGNED) Desc",1 );
			if (count($coa_dtls_code_return)>0)
			{
				foreach($coa_dtls_code_return as $key)
				{			
					$coa_dtls_code_aray = explode('-', $key[csf("ac_dtls_code")]);
					$coa_dtls_code = str_replace("'", '',$txt_ac_code)."-".($coa_dtls_code_aray[1]+1);
				}
			}
			else $coa_dtls_code = str_replace("'", '',$txt_ac_code)."-1";
			 
			$data_array="(".$dtls_id.",".$update_id.",".$txt_ac_code.",'".$coa_dtls_code."',".$txt_description.")";
			//echo "insert into ac_coa_dtls (".$field_array.") values ".$data_array;die;
			$rID=sql_insert("ac_coa_dtls",$field_array,$data_array,1);
				
			if($db_type==0)
			{
				if($rID ){
					mysql_query("COMMIT");  
					echo "0**".str_replace("'", '', $txt_ac_code);
				}
				else{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'", '', $txt_ac_code);
				}
			}
			disconnect($con);
			die;
		}
	}
	else if ($operation==1)   // Update Here==========================================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		$field_array1="description";
		
		$data_array1="".$txt_description."";
		//echo "insert into ac_coa_dtls (".$field_array.") values ".$data_array;die;
		 $rID=sql_update("ac_coa_dtls",$field_array1,$data_array1,"id","".$update_id_dtls."",1);
			
		if($db_type==0)
			{
				if($rID ){
					mysql_query("COMMIT");  
					echo "1**".str_replace("'", '', $txt_ac_code);
				}
				else{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'", '', $txt_ac_code);
				}
			}
			disconnect($con);
			if($db_type==2 || $db_type==1 )
			{
			echo "1**".$rID;
			}
	}
}

?>