<?
/*
Created by:		:Mohammad Abdul Kaiyum
Date:			:07-10-2015






****************************************************************************/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------

echo load_html_head_contents("User Creation","../", 1, 1, $unicode,'','');
	
							//($title, $path, $filter, $popup, $unicode, $multi_select, $am_chart)
?>
<script language="javascript">
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  	 
var permission='<? echo $permission; ?>';

//get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )

function fnc_user_creation(operation)
{
	//alert('success');
	if (form_validation('txt_request_user_id*txt_request_first_name*txt_request_last_name*txt_request_telephone*txt_request_email*cbo_request_office_level*txt_us_user_id*txt_us_first_name*txt_us_last_name*cbo_us_gender_level*txt_us_title*cbo_user_office_level*txt_us_location*txt_us_mobile*txt_us_email*txt_admin_user_id*txt_admin_start_date*cbo_admin_ac_level*txt_admin_make_ac_exis_ac','User ID*First Name*Last Name*Telephone*Email*Office*User ID*First Name*Last Name*Gender*Title*Office*Location*Mobile*Email*User ID*Start Date*Account Type*Make Account Similar Existing Account')==false)
	{
		return;
	}
		
		var data="action=save_update_delete&operation="+operation+get_submitted_data_string('txt_request_user_id*txt_request_first_name*txt_request_last_name*txt_request_telephone*txt_request_email*cbo_request_office_level*txt_us_user_id*txt_us_first_name*txt_us_last_name*cbo_us_gender_level*txt_us_title*cbo_user_office_level*txt_us_location*txt_us_mobile*txt_us_email*txt_admin_user_id*txt_admin_start_date*cbo_admin_ac_level*txt_admin_make_ac_exis_ac',"../");
		
		//freeze_window(operation);
		http.open("POST","requires/new_user_creation_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_user_creation_reponse;
}

function fnc_user_creation_reponse()
{
	if(http.readyState == 4) 
	{
		alert(http.responseText);
		var reponse=trim(http.responseText).split('**');
		/*if(reponse[0]==15) 
		{ 
			 setTimeout('fnc_yarn_count_info( 0 )',8000); 
		}
		else
		{
			if (reponse[0].length>2) reponse[0]=10;
			
			show_msg(reponse[0]);
			show_list_view(reponse[1],'search_list_view','yarn_count_list_view','../item_details/requires/yarn_count_controller','setFilterGrid("list_view",-1)');
			reset_form('yarncountinfo_1','','');
			set_button_status(0, permission, 'fnc_yarn_count_info',1);
			release_freezing();
		}*/
	}
}
<!-- popup window and get result or value and set main form -->
function openmypage(pglink, pgtitle){
emailwindow=dhtmlmodal.open('EmailBox', 'iframe', pglink, pgtitle);
emailwindow.onclose=function()
{
	var order_id=this.contentDoc.getElementById("company_selection_popup")
	//alert(order_id.value);
	document.getElementById('txt_dbclick').value=order_id.value;
}
	}
	<!-- End popup window and get result or value and set main form -->
	
	
function myfuntion(mylink,mytitle)
{
	
emailwindow=dhtmlmodal.open('EmailBox', 'iframe', mylink, mytitle, 'width=650px,height=350px,center=1,resize=1,scrolling=0','../');
emailwindow.onclose=function()
{
	var order_id=this.contentDoc.getElementById("naziiiim")
	//alert(order_id.value);
	document.getElementById('txt_valid2').value=order_id.value;
	emailwindow.onclose = function(){
		var getreturn = this.contentDoc.getElementById("myvalue");
		document.getElementById("txt_valid2").value =getreturn.value;
		
		}
}
	
}

	
function sho_user()
{
alert ('gfhgfgfhgf');return;
}
	
function sabbir_ho(){
	alert('where r u ?');
	}
	
	function onclick_me($gender)
	{
		if($gender==1)
		{
			//alert('Male');
			 $('#cbo_admin_ac_level').removeAttr("disabled");
		}
		else
		{
			//alert('Female Other');
			 $('#cbo_admin_ac_level').attr('disabled', 'disabled');
		}
		
		//var x = document.getElementById("cbo_us_gender_level").value;
	}	
function change($value){
		if($value==1 || $value==2){
			$('#myselect').removeAttr("disabled");
			}
	    else{
			$('#myselect').attr("disabled","1");
			}
	}	
</script>

</head>
<body onLoad="set_hotkey()">
<div align="center" style="width:100%">
	 <? echo load_freeze_divs ("../",$permission);  ?>
     <form name="usercreationform_1" id="usercreationform_1" autocomplete="off">
				<fieldset style="width:200px;">
					
                    <table width="100%">
                    	<tr>
                        	<td width="33%" align="center" valign="top">
                            	<fieldset style="width:95%;">
								<legend> Requsition member</legend>
                                    <div style="width:100%;"  align="center">
                            <table width="250">
                                <tr>
                                    <td>User ID</td>
                                    <td>                                      
                                        <input type="text" name="txt_request_user_id" tabindex="1" id="txt_request_user_id" class="text_boxes" style="width:120px"/>
                                        <input type="hidden" name="txt_master_id" tabindex="1" id="txt_master_id" class="text_boxes" style="width:120px"/>                                    </td>
                                </tr>
                                  
                                    <td>First Name</td>
                                    <td>
                                          <input type="text" name="txt_request_first_name" tabindex="5" id="txt_request_first_name" class="text_boxes" style="width:120px">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Last Name</td>
                                    <td>                                         
                                        <input type="text" name="txt_request_last_name" tabindex="3" id="txt_request_last_name" class="text_boxes" style="width:120px">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Telephone</td>
                                    <td>                                         
                                        <input type="text" name="txt_request_telephone" tabindex="" id="txt_request_telephone" class="text_boxes" style="width:120px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>
                                      <input type="text" name="txt_request_email" tabindex="" id="txt_request_email" class="text_boxes" style="width:120px" >
                                         
                                         
                                    </td>
                                </tr>
    
                                <tr>
                                    <td>Office</td>
                                    <td>
                                                                     	
                                    	<? 
			echo create_drop_down( "cbo_user_office_level", 230, "select id, company_name from lib_company", "id,company_name",'', "", "9" ,"","0",""," ");
											//$field_id, $field_width, $query, $field_list, $show_select, $select_text_msg, $selected_index, $onchange_func, $is_disabled, $array_index, $fixed_options, $fixed_values, $not_show_array_index, $tab_index, $new_conn, $field_name
										?>	
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>select drowdown</td>
                                    <td>
                                                                     	
                                    	<?
								//function load_drop_down( plink, data, action, container )
                                    echo create_drop_down( "cbo_company_name", 150, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down( 'requires/global_user_options_controller',this.value, 'load_drop_down_buyer', 'buyer_td' );" );
                                
											//$field_id, $field_width, $query, $field_list, $show_select, $select_text_msg, $selected_index, $onchange_func, $is_disabled, $array_index, $fixed_options, $fixed_values, $not_show_array_index, $tab_index, $new_conn, $field_name
										?>
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>load dropdown</td>
                                    <td id="buyer_td">
                                <? 
                                    echo create_drop_down( "cbo_buyer_name", 130, $blank_array,"", 1, "-- All Buyer --", $selected, "",0,"" );
                                ?>
                            </td>
                                </tr>
                              
                                <tr>
                                	 <td>Select</td>
                                     <td>
                                     	<select style="width:132px" id="myselect" name="myselect" disabled>
                                        	<option>One</option>
                                            <option>Two</option>
                                            <option>Three</option>
                                        </select>
                                     
                                     </td>
 
                                </tr>
  
                            </table>
                        </div>
                         
                    			</fieldset>
                           </td> 
                         <td width="33%" align="center" valign="top">
                            	<fieldset style="width:95%;">
								<legend> User Info</legend>
                                    <div style="width:100%;"  align="center">
                            <table width="350">
                                <tr>
                                    <td>User ID</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_user_id" tabindex="" id="txt_us_user_id" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>First Name</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_first_name" tabindex="" id="txt_us_first_name" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>Last Name</td>
                                    <td> 
                                            <input type="text" name="txt_us_last_name" tabindex="" id="txt_us_last_name" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>Gender</td>
                                    <td>
                                        <select name="cbo_us_gender_level" id="cbo_us_gender_level" class="combo_boxes" onChange="onclick_me(this.value);" tabindex="" style="width:232px" >
                                            <option value="0">-- Select --</option>
                                            <option value="1" >Male</option>
                                            <option value="2">Female</option>
                                            <option value="3" >Other</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                <tr>
                                    <td>Gender</td>
                                    <td>
                                        <select name="cbo_us_gender_level" id="cbo_us_gender_level" class="combo_boxes" tabindex="" style="width:232px" onChange="sho_user()">
                                            <option value="0">-- Select --</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other" onClick="sabbir_ho()">Other</option>
                                        </select>
                                    </td>
                                </tr>
                                    <td>Title</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_title" tabindex="" id="txt_us_title" class="text_boxes" style="width:220px" >	 
                                    </td>
                                </tr>
                                <tr>
                                    <td>Office</td>
                                            <td>
                                   	                              	
                                    	<? 
			echo create_drop_down( "cbo_user_office_level", 230, "select id, company_name from lib_company", "id,company_name",'', "", "9" ,"","0",""," ");
											//$field_id, $field_width, $query, $field_list, $show_select, $select_text_msg, $selected_index, $onchange_func, $is_disabled, $array_index, $fixed_options, $fixed_values, $not_show_array_index, $tab_index, $new_conn, $field_name
										?>	
                                    </td>								 
                                </tr>
                                <tr>
								<td>Unit Name</td>
								<td>
                                <input type="text" name="txt_dbclick" id="txt_dbclick" placeholder="Double Click for Company" class="text_boxes" style="width:220px" onDblClick="openmypage('requires/new_user_creation_controller.php?action=com_pop','Company Selection')" readonly>
                                <input type="hidden" name="cbo_unit_name" id="cbo_unit_name" class="text_boxes" style="width:220px" readonly >
                                 
								</td>
							</tr>
                            
                            
                            <tr>
                            
                            <td>
                             valid name haha
                            </td>
                            <td>
                            <input type="text" name="txt_valid2" id="txt_valid2" placeholder="double click" class="text_boxes" style="width:220px" onDblClick="myfuntion('requires/new_user_creation_controller.php?action=mouse','Sabbbbir')" readonly>
                            
                            </td>
                            </tr>
                            
                                <tr>
                                    <td>Location</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_location" tabindex="" id="txt_us_location" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>Mobile</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_mobile" tabindex="" id="txt_us_mobile" class="text_boxes" style="width:220px">
                                         
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_email" tabindex="" id="txt_us_email" class="text_boxes" style="width:220px">                                       
                                         
                                    </td>
                                </tr>
                               
                                  <tr>
                                  		<td colspan="2" align="center">
                                        	<table width="80%">
                                            	<tr>
                                                	<td width="50%" class="image_uploader"   onClick="file_uploader ( '../', document.getElementById('txt_master_id').value,'text_image', 'user_info', 0 ,0)" align="center"><strong>CLICK TO ADD IMAGE</strong> </td>
                                                    
                                                    <td width="50%" class="image_uploader"   onClick="file_uploader ( '../img', document.getElementById('txt_master_id').value,'', 'user_info',0,0)" align="center"><strong>CLICK TO ADD IMAGE</strong> </td>                       
                                                  
                                                  
                                                  <!--  file_uploader ( '../../', document.getElementById('txt_booking_no').value,'', 'service_booking', 0 ,1)      -->
                                                    
                                                    
                                                   <!-- file_uploader ( url, mst_id, det_id,  form, file_type, is_multi, show_button ) -->
                                                    
                                                </tr>
                                             </tr>
                                         </td>
                                         </table>
    
                            </table>
                        </div>
                    			</fieldset>
                            </td>
                            </td>

                          <td width="33%" align="center" valign="top">
                            	<fieldset style="width:95%;">
								<legend> Admin/Privilege</legend>
                                    <div style="width:100%;"  align="center">
                            <table width="250">
                                    	<tr>
                                    <td width="100">User ID</td>
                                    <td>
                                         
                                            <input type="text" name="txt_admin_user_id" tabindex="" id="txt_admin_user_id" class="text_boxes" style="width:100px">
                                         
                                         
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>Start Date</td>
                                    <td>
                                         
                                        <input type="text" size="12" name="txt_admin_start_date" id="txt_admin_start_date" tabindex="" class="datepicker"  style="width:100px"/>									 
                                         
                                    </td>
                                </tr>
                                    <tr>
                                    <td>Account type</td>
                                    <td>
                                        <select name="cbo_admin_ac_level" id="cbo_admin_ac_level" class="combo_boxes" tabindex="" style="width:110px" disabled >
                                            <option value="0">-- Select --</option>
                                            <option value="general">General User</option>
                                            <option value="admin">Admin User</option>
                                            <option value="demo">Demo User</option>
                                            <option value="buyer">Buyer User</option>
                                        </select>
                                    </td>
                                </tr>
                                
                                
                                    <tr>
                                    <td>Make AC similar existing AC</td>
                                    <td>
                                         
                                            <input type="text" name="txt_admin_make_ac_exis_ac" tabindex="" id="txt_admin_make_ac_exis_ac" class="text_boxes" style="width:100px" >
                                         
                                         
                                    </td>
                                </tr>
                            
                                   
                            </table>
                        </div>
                    			</fieldset>
                            </td>
                            </td>
                        
                        <tr>
                        	<td colspan="3" align="center" class="button_container"> 
                             <? echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_1',0,0)",1) ; 				 
							  ?>
                             
                        <!--     function load_submit_buttons( $permission, $sub_func, $is_update, $is_show_print, $refresh_function, $btn_id, $is_show_approve )

		                         function reset_form( forms, divs, fields, default_val, extra_func, non_refresh_ids ) 
                        
                         -->
                             
                             
                            </td>
                        </tr>

                    </fieldset>
                         </div>
                        <tr>
                        	<td colspan="3" align="center">
                            	<fieldset style="width:95%;">
								<legend>Pending Requisition List</legend>
                             <?   
//                      $companyarr=return_library_array( "select id, request_id from user_requisition",'id','request_id');
//$arr=array(0=>$companyarr);
//$sql="select id,request_id,request_first_name,request_last_name from  user_requisition where is_deleted=0";
 /*$sql="select request_id,request_first_name,request_last_name,request_telephone,request_email from  user_requisition";
            echo create_list_view("list_view", "Request ID,Request First Name,Request Last Name,Request Telephone,Request Email","150,150","800","230",0, $sql , "get_php_form_data", "txt_request_user_id", "update_data",1,'', $arr, 'request_id,request_first_name,request_last_name,request_telephone,request_email', "requires/new_user_creation_controller",'setFilterGrid("list_view",-1);','0,0,0') ;	*/
                     // $arr=array (3=>$yes_no); 
					 

//			 echo  create_list_view ( "list_view", " Module Name,File Location,Sequence,Visiblity", "150,100,150","600","220",0, "select  main_module,file_name,mod_slno,status,m_mod_id from main_module order by mod_slno", "get_php_form_data", "m_mod_id", "'load_php_data_to_form'", 1, "0,0,0,status", $arr , "main_module,file_name,mod_slno,status", "../tools/requires/create_main_module_controller", 'setFilterGrid("list_view",-1);' ) ; 



                $sql="select request_id,request_last_name,request_first_name,request_telephone,request_email,request_office from user_requisition";
				//print_r($sql); 
                echo create_list_view("list_view","Request Id,First Name,Last Name,Mobile,Email,Office","150,150,150,150,150", "900","230",1, $sql, "get_php_form_data", 'request_id', "'update_data'", 1, '',0, 'request_id,request_first_name,request_last_name,request_telephone,request_email,request_office', "requires/new_user_creation_controller",'setFilterGrid("list_view",-1);','0,0,0,0',1) ;	
				
				
				// create_list_view( $table_id, $tbl_header_arr, $td_width_arr, $tbl_width, $tbl_height, $tbl_border, $query, $onclick_fnc_name, $onclick_fnc_param_db_arr, $onclick_fnc_param_sttc_arr,  $show_sl, $field_printed_from_array_arr,  $data_array_name_arr, $qry_field_list_array, $controller_file_path, $filter_grid_fnc, $fld_type_arr, $summary_flds, $check_box_all ,$new_conn )
                
?>
                         </fieldset>
                            </td>
                        </tr>  
                    </table>
                     
				</fieldset>
                 

             <div>
			<p style="float:left;background-color:#96B6E0;text-align:center;margin-top:5px;" height="30"> <input type="hidden" name="update_id" id="update_id"/> 
									
			</p>
			</div>
		</form>
     
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
