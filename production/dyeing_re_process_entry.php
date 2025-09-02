<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Topping Adding Stripping Recipe Entry
Functionality	:	
JS Functions	:
Created by		:	Fuad 
Creation date 	: 	11.03.2015
Updated by 		: 		
Update date		:    
QC Performed BY	:		
QC Date			:	
Comments		:



*/
session_start(); 
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Recipe Entry Info", "../", 1, 1,$unicode,1);

?>	
<script>

	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';

	function show_details()
	{
		var cbo_dyeing_re_process = $('#cbo_dyeing_re_process').val();
		var cbo_company_id = $('#cbo_company_id').val();
		var cbo_sub_process = $('#cbo_sub_process').val();
		var recipe_id=$('#txt_recipe_no').val();
		var update_id='';
		
		if(form_validation('cbo_dyeing_re_process*txt_recipe_no*cbo_company_id*txt_batch_no*cbo_sub_process','Dyeing Re-Process*Recipe No*Company*Batch No*Sub Process')==false)
		{
			return;
		}
		
		var list_view_orders = return_global_ajax_value( cbo_company_id+'**'+cbo_sub_process+'**'+update_id+'**'+recipe_id+'**'+cbo_dyeing_re_process+"**1", 'item_details', '', 'requires/dyeing_re_process_entry_controller');
		if(list_view_orders!='')
		{
			$("#list_container_recipe_items").html(list_view_orders);
			setFilterGrid('tbl_list_search',-1);
		}
	}

	function color_row(tr_id)
	{
		var txt_ratio=$('#txt_ratio_'+tr_id).val()*1;

		if(form_validation('cbo_dose_base_'+tr_id,'Dose Base')==false)
		{
			$('#txt_ratio_'+tr_id).val('');
			return;
		}
		else
		{
			if(txt_ratio>0)
			{
				$('#search' + tr_id).css('background-color','yellow');
			}
			else
			{
				$('#search' + tr_id).css('background-color','#FFFFCC');
			}
		}
		
		var stock_check=$('#stock_qty_'+tr_id).html();
		//alert (stock_check);
		if(txt_ratio<=0)
		{
			$('#txt_ratio_'+tr_id).val('');
			$('#txt_ratio_' + tr_id).css('background-color','White');
			return;
		}
		if(stock_check<=0)
		{
			$('#txt_ratio_' + tr_id).css('background-color','Red');
		}
		else
		{
			$('#txt_ratio_' + tr_id).css('background-color','White');
		}
	}
			
	function fnc_recipe_entry(operation)
	{
		if(operation==4)
		{
			var report_title=$( "div.form_caption" ).html();
			print_report( $('#cbo_company_id').val()+'*'+$('#update_id').val()+'*'+$('#txt_labdip_no').val()+'*'+report_title, "recipe_entry_print", "requires/dyeing_re_process_entry_controller") 
			//return;
			show_msg("3");
		}
		else if(operation==0 || operation==1 || operation==2)
		{
			if(form_validation('cbo_dyeing_re_process*txt_recipe_no*cbo_company_id*txt_batch_weight*txt_liquor*txt_recipe_date*cbo_sub_process','Dyeing Re-Process*Recipe No*Company*Batch Weight*Total Liquor*Recipe Date*Sub Process')==false)
			{
				return;
			}
			
			var row_num=$('#tbl_list_search tbody tr').length-1;
			var data_all=""; var i=0;
	
			for(var j=1; j<=row_num; j++)
			{
				var txt_ratio=$('#txt_ratio_'+j).val();
				var updateIdDtls=$('#updateIdDtls_'+j).val();
				var dose=$('#cbo_dose_base_'+j).val();
				
				if(updateIdDtls!="" || txt_ratio*1>0)
				{
					if (form_validation('cbo_dose_base_'+j,'Dose Base')==false)
					{
						return;
					}
					
					i++;
					data_all+="&txt_seqno_" + i + "='" + $('#txt_seqno_'+j).val()+"'"+"&product_id_" + i + "='" + $('#product_id_'+j).text()+"'"+"&txt_item_lot_" + i + "='" + $('#txt_item_lot_'+j).val()+"'"+"&cbo_dose_base_" + i + "='" + $('#cbo_dose_base_'+j).val()+"'"+"&txt_ratio_" + i + "='" + $('#txt_ratio_'+j).val()+"'"+"&recipe_qty_" + i + "='" + $('#recipe_qty_'+j).text()+"'"+"&cbo_adj_type_" + i + "='" + $('#cbo_adj_type_'+j).val()+"'"+"&txt_adj_per_" + i + "='" + $('#txt_adj_per_'+j).val()+"'"+"&adj_qnty_" + i + "='" + $('#adj_qnty_'+j).val()+"'"+"&txt_adj_ratio_" + i + "='" + $('#txt_adj_ratio_'+j).val()+"'"+"&updateIdDtls_" + i + "='" + $('#updateIdDtls_'+j).val()+"'";
				}
			}
			//alert (data_all);return;
			if(i<1)
			{
				alert("Please Insert Ratio At Least One Item");
				return;
			}
			
			var data="action=save_update_delete&operation="+operation+get_submitted_data_string('cbo_dyeing_re_process*txt_recipe_no*txt_labdip_no*cbo_company_id*cbo_location*txt_recipe_date*cbo_order_source*txt_booking_no*txt_booking_id*txt_recipe_des*txt_batch_id*cbo_buyer_name*cbo_method*txt_color*txt_color_id*cbo_color_range*txt_batch_weight*txt_liquor*txt_batch_ratio*txt_liquor_ratio*cbo_sub_process*txt_remarks*update_id',"../")+data_all+'&total_row='+i;
			
			//alert (data);return;
			freeze_window(operation);
			http.open("POST","requires/dyeing_re_process_entry_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange=fnc_recipe_entry_Reply_info;
		}
	}
	
	function fnc_recipe_entry_Reply_info()
	{
		if(http.readyState == 4) 
		{
			//release_freezing();	return;//alert(http.responseText);
			var reponse=trim(http.responseText).split('**');	
			show_msg(trim(reponse[0]));
			if(reponse[0]==0 || reponse[0]==1 || reponse[0]==2)
			{
				document.getElementById('update_id').value = reponse[1];
				document.getElementById('txt_sys_id').value = reponse[1];
				var recipe_id = $('#txt_recipe_no').val();
				var dyeing_re_process = $('#cbo_dyeing_re_process').val();
				show_list_view(reponse[1], 'recipe_item_details', 'recipe_items_list_view', 'requires/dyeing_re_process_entry_controller', '' ) ;
				show_list_view(reponse[1]+"**"+recipe_id+"**"+dyeing_re_process,'recipe_items','recipe_items','requires/dyeing_re_process_entry_controller','');
				$('#list_container_recipe_items').html('');
				$('#cbo_sub_process').val(0);
				disable_enable_fields('cbo_dyeing_re_process*cbo_company_id*txt_recipe_no',1);
				set_button_status(0, permission, 'fnc_recipe_entry',1,1);	
			}
			else if(reponse[0]==11)
			{
				alert('Duplicate Sub Process Not Alllowed.');
			}
			else if(reponse[0]==14)
			{
				alert('Bellow Dyes And Chemical Issue Requisition Found. Change Not Allowed.\n Requisition No: '+reponse[1]);
			}
			release_freezing();	
		}
	}
	
	function openmypage_recipeNo()
	{
		var cbo_dyeing_re_process = $('#cbo_dyeing_re_process').val();
		var cbo_company_id = $('#cbo_company_id').val();
		
		if (form_validation('cbo_dyeing_re_process*cbo_company_id','Company*Dyeing Re-Process')==false)
		{
			return;
		}
		else
		{ 	
			var title = 'Recipe Selection Form';	
			var page_link='requires/dyeing_re_process_entry_controller.php?cbo_company_id='+cbo_company_id+'&cbo_dyeing_re_process='+cbo_dyeing_re_process+'&action=recipe_popup';
			  
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=960px,height=390px,center=1,resize=1,scrolling=0','');
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var recipe_id=this.contentDoc.getElementById("hidden_recipe_id").value;	 //Access form field with id="emailfield"
				
				if(recipe_id!="")
				{
					//freeze_window(5);
					$('#list_container_recipe_items').html('');
					
					if(cbo_dyeing_re_process==1)
					{
						var data =return_global_ajax_value(recipe_id, 'load_batch', '', 'requires/dyeing_re_process_entry_controller');
						var batchNos = eval("(" + data + ")");
						
						$("#txt_batch_no option[value!='0']").remove();
						for(var i=0; i<batchNos.length; i++)
						{	
							$("#txt_batch_no").append("<option value='"+batchNos[i].id+"'>"+batchNos[i].name+"</option>");
						}
						get_php_form_data(recipe_id, "populate_data_from_recipe_search_popup", "requires/dyeing_re_process_entry_controller" );
					}
					else
					{
						get_php_form_data(recipe_id, "populate_data_from_search_popup", "requires/dyeing_re_process_entry_controller" );
					}
					show_list_view(recipe_id+"**"+cbo_dyeing_re_process, 'recipe_item_details', 'recipe_items_list_view', 'requires/dyeing_re_process_entry_controller', '' ) ;
					release_freezing();
				} 
			}
		}
	}
	
	function openmypage_sysNo()
	{
		var cbo_company_id = $('#cbo_company_id').val();
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		else
		{ 	
			var title = 'System ID Selection Form';	
			var page_link = 'requires/dyeing_re_process_entry_controller.php?cbo_company_id='+cbo_company_id+'&action=systemid_popup';
			  
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=880px,height=390px,center=1,resize=1,scrolling=0','');
			
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var update_id=this.contentDoc.getElementById("hidden_update_id").value;	 //Access form field with id="emailfield"
				
				if(update_id!="")
				{
					freeze_window(5);

					reset_form('recipeEntry_1','list_container_recipe_items*recipe_items_list_view*recipe_items','','','','');
					get_php_form_data(update_id, "populate_data_from_recipe", "requires/dyeing_re_process_entry_controller" );
					var recipe_id = $('#txt_recipe_no').val();
					var dyeing_re_process = $('#cbo_dyeing_re_process').val();

					show_list_view(update_id, 'recipe_item_details', 'recipe_items_list_view', 'requires/dyeing_re_process_entry_controller', '' ) ;
					show_list_view(update_id+"**"+recipe_id+"**"+dyeing_re_process,'recipe_items','recipe_items','requires/dyeing_re_process_entry_controller','');
	
					set_button_status(0, permission, 'fnc_recipe_entry',1,1);
					release_freezing();
				} 
			}
		}
	}
	
	function load_batch_data(batch_id)
	{
		get_php_form_data(batch_id, "populate_data_from_batch", "requires/dyeing_re_process_entry_controller" );
	}
	
	function reset_div()
	{
		$('#list_container_recipe_items').html('');
		$(".accordion_h").each(function() 
		{
			 var tid=$(this).attr('id'); 
			 tid=tid+"span";
			 $('#'+tid).html("+");
		});
		set_button_status(0, permission, 'fnc_recipe_entry',1,0);
	}
	
	function fnc_item_details(sub_process_id, type)
	{
		if (form_validation('txt_batch_no*txt_batch_weight*txt_liquor*txt_batch_ratio','Batch No*Batch Weight*Batch Ratio*Liquor Ratio')==false)
		{
			return;
		}
		
		$(".accordion_h").each(function() {
			 var tid=$(this).attr('id'); 
			 tid=tid+"span";
			 $('#'+tid).html("+");
		});
		
		$('#accordion_h'+sub_process_id+'span').html("-");
		var cbo_dyeing_re_process = $('#cbo_dyeing_re_process').val();
		var cbo_company_id= $('#cbo_company_id').val();
		var recipe_id=$('#txt_recipe_no').val();
		var txt_batch_weight = $('#txt_batch_weight').val();
		var total_liquor= $('#txt_liquor').val();
		var actual_batch_weight = $('#txt_actual_batch_wgt').val();
		var actual_total_liquor= $('#hide_actual_liquor').val();
		$('#cbo_sub_process').val(sub_process_id);
		
		var update_id='';
		if(type==1)
		{
			update_id= $('#update_id').val();	
		}
		else
		{
			update_id='';
		}
		//alert(update_id);
		show_list_view(cbo_company_id+'**'+sub_process_id+"**"+update_id+"**"+recipe_id+"**"+cbo_dyeing_re_process+"**0**"+txt_batch_weight+"**"+total_liquor+"**"+actual_batch_weight+"**"+actual_total_liquor, 'item_details', 'list_container_recipe_items', 'requires/dyeing_re_process_entry_controller', '');
		setFilterGrid('tbl_list_search',-1);
		
		if(type==1)
		{
			if(update_id=="") set_button_status(0, permission, 'fnc_recipe_entry',1,1);
			else set_button_status(1, permission, 'fnc_recipe_entry',1,1);
		}
		else
		{
			set_button_status(0, permission, 'fnc_recipe_entry',1,1);
		}
	}
	
	function openmypage_itemLot(id)
	{
		var cbo_company_id = $('#cbo_company_id').val();
		var txt_prod_id = $('#txt_prod_id_'+id).val();
		var txt_item_lot = $('#txt_item_lot_'+id).val();
		//alert  (txt_prod_id);
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		else
		{ 	
			var title = 'Item Lot Selection Form';	
			var page_link = 'requires/dyeing_re_process_entry_controller.php?cbo_company_id='+cbo_company_id+'&txt_prod_id='+txt_prod_id+'&txt_item_lot='+txt_item_lot+'&action=itemLot_popup';
			  
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=350px,height=390px,center=1,resize=1,scrolling=0','');
			
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var item_lot=this.contentDoc.getElementById("item_lot").value;
				if(item_lot!="")
				{
					freeze_window(5);
					document.getElementById("txt_item_lot_"+id).value=item_lot;
					release_freezing();
				} 
			}			
		}
	}
	
	function calculate(i,field_id)
	{
		var total_liquor=$("#txt_liquor").val()*1;	
		var batch_weight=$("#txt_batch_weight").val()*1;	
		var cbo_dose_base=$("#cbo_dose_base_"+i).val()*1;	
		var txt_ratio=$("#txt_ratio_"+i).val()*1;
		var txt_adj_ratio=$("#txt_adj_ratio_"+i).val()*1;	
		var txt_adj_per = $("#txt_adj_per_"+i).val()*1;
		var cbo_adj_type = $("#cbo_adj_type_"+i).val();	
	    var adj_qnty=$("#adj_qnty_"+i).val()*1;	
		var recipe_qty=$("#recipe_qty_"+i).text()*1;
		
		if(field_id=="txt_adj_per_")
		{	
			var ratio=(txt_adj_per/100)*txt_ratio;
			if(cbo_dose_base==1)
			{
				var adj_qnty=(total_liquor*ratio)/1000;
			}
			else
			{
				var adj_qnty=(batch_weight*ratio)/100;
			}

			$('#txt_adj_ratio_'+i).val(ratio.toFixed(4));
			$('#adj_qnty_'+i).val(adj_qnty.toFixed(4));
		}
		else if(field_id=="adj_qnty_")
		{
			var adj_per=(adj_qnty*100)/recipe_qty;
			var ratio=(adj_per/100)*txt_ratio;
			
			$('#txt_adj_ratio_'+i).val(ratio.toFixed(4));
			$('#txt_adj_per_'+i).val(adj_per.toFixed(4));
		}
		else if(field_id=="txt_adj_ratio_")
		{
			if(cbo_dose_base==1)
			{
				var adj_qnty=(total_liquor*txt_adj_ratio)/1000;
				var adj_per=(adj_qnty*100)/recipe_qty;
				$('#txt_adj_per_'+i).val(adj_per.toFixed(4));
				$('#adj_qnty_'+i).val(adj_qnty.toFixed(4));
			}
		}
	}
	
	function color_row(tr_id)
	{
		var txt_ratio=$('#txt_ratio_'+tr_id).val()*1;

		if(form_validation('cbo_dose_base_'+tr_id,'Dose Base')==false)
		{
			$('#txt_ratio_'+tr_id).val('');
			return;
		}
		else
		{
			if(txt_ratio>0)
			{
				$('#search' + tr_id).css('background-color','yellow');
			}
			else
			{
				$('#search' + tr_id).css('background-color','#FFFFCC');
			}
		}
		
		var stock_check=$('#stock_qty_'+tr_id).html();
		//alert (stock_check);
		if(txt_ratio<=0)
		{
			$('#txt_ratio_'+tr_id).val('');
			$('#txt_ratio_' + tr_id).css('background-color','White');
			return;
		}
		if(stock_check<=0)
		{
			$('#txt_ratio_' + tr_id).css('background-color','Red');
		}
		else
		{
			$('#txt_ratio_' + tr_id).css('background-color','White');
		}
	}
	
	function seq_no_val(id)
	{
		var row_num=$('#tbl_list_search tbody tr').length-1;
		var seq_no =new Array(); 
		var k=0;
		for(var j=1; j<=row_num; j++)
		{
			if(j!=id)
			{
				 
				if( $('#txt_seqno_'+j).val()*1>0) 
				{ 
					seq_no[k]=$('#txt_seqno_'+j).val()*1;
					k++;
				}
			}
		}
		var largest=0;
		if(seq_no!='')
		{
			var largest = Math.max.apply(Math, seq_no);
		}
		if(largest=='')
		{
			largest=0;
		}//alert (largest)
		
		
		largest=largest+1;
		
		for(var i=1;i<=largest;i++)
		{
			if ($('#txt_ratio_'+id).val()!='')
			{
				if ($('#txt_seqno_'+id).val()=='')
				{
					$('#txt_seqno_'+id).val(largest);
				}
			}
			else
			{
				$('#txt_seqno_'+id).val('');
			}
		}
	}
	
	function row_sequence(row_id)
	{
		var row_num=$('#tbl_list_search tbody tr').length-1;
		var txt_seq=$('#txt_seqno_'+row_id).val();
		//var seq_no=1;
		if(txt_seq=="")
		{
			return;	
		}
		
		for(var j=1; j<=row_num; j++)
		{
			if(j==row_id)
			{
				continue;
			}
			else
			{
				var txt_seq_check=$('#txt_seqno_'+j).val();
				
				if(txt_seq==txt_seq_check)
				{
					alert("Duplicate Seq No. "+txt_seq);
					$('#txt_seqno_'+row_id).val('');
					return;
				}
			}
		}
	}
	
	function load_sub_process()
	{
		/*var cbo_dyeing_re_process=$('#cbo_dyeing_re_process').val();
		if(cbo_dyeing_re_process==3)
		{
			$("#cbo_sub_process option[value='90']").remove();
			if($('#cbo_sub_process option:last').val()!=70)
			{
				$("#cbo_sub_process").append('<option value="70">Color Remove</option><option value="90">Others</option>');
			}
		}
		else
		{
			$("#cbo_sub_process option[value='70']").remove();
			$("#cbo_sub_process").val(0);
		}*/
		
		var cbo_dyeing_re_process=$('#cbo_dyeing_re_process').val();
		reset_form('recipeEntry_1','list_container_recipe_items*recipe_items_list_view*batch_type','','','','txt_sys_id*cbo_dyeing_re_process*cbo_company_id*cbo_location*cbo_method*txt_remarks');
		
		if(cbo_dyeing_re_process==1)
		{
			$('#batch_td').html('<select name="txt_batch_no" id="txt_batch_no" class="combo_boxes" onChange="load_batch_data(this.value);" style="width:80px"><option value="0">-- Select --</option></select>');
		}
		else
		{
			$('#batch_td').html('<input type="text" name="txt_batch_no" id="txt_batch_no" class="text_boxes" style="width:70px;" placeholder="Display" disabled />');
		}
	}	
	
	function caculate_tot_liquor()
	{
		var batch_weight=$('#txt_batch_weight').val();
		var tot_liquor=($('#txt_batch_ratio').val()*1)*($('#txt_liquor_ratio').val()*1)*(batch_weight*1);
		$('#txt_liquor').val(tot_liquor);
	}
	
</script>
</head>

<body onLoad="set_hotkey();">
<div style="width:100%;" align="center">
	<? echo load_freeze_divs ("../",$permission); ?>
	<fieldset style="width:1230px;">
	<legend>Recipe Entry</legend> 
		<form name="recipeEntry_1" id="recipeEntry_1"> 
			<fieldset style="width:1110px; margin-bottom:10px">
            	<table width="1100"><tr><td width="910" valign="top">
                    <table width="910" border="0" cellpadding="2" cellspacing="2">
                        <tr>
                            <td colspan="3" align="right"><strong>System ID</strong></td>
                            <td align="left">
                                <input type="text" name="txt_sys_id" id="txt_sys_id" class="text_boxes" style="width:140px;" placeholder="Double click to search" onDblClick="openmypage_sysNo();" readonly />
                                <input type="hidden" name="update_id" id="update_id"/>
                            </td>
                            <td colspan="2">
                                <div id="batch_type" style="color:#F00; font-size:18px"></div>
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption" width="120">Dyeing Re-Process</td>
                            <td>
                                <?
                                    echo create_drop_down("cbo_dyeing_re_process", 152, $dyeing_re_process,"", 1,"-- Select Re_Process --", 0,"load_sub_process();");
                                ?>
                            </td>
                            <td class="must_entry_caption" width="120">Recipe No</td>
                            <td>
                                <input type="text" name="txt_recipe_no" id="txt_recipe_no" class="text_boxes" style="width:140px;" placeholder="Double click to search" onDblClick="openmypage_recipeNo();" readonly/>
                            </td>
                            <td>Actual Batch Weight</td>
                            <td>
                                <input type="text" name="txt_actual_batch_wgt" id="txt_actual_batch_wgt" class="text_boxes_numeric" style="width:140px;" placeholder="Display" disabled/>
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Labdip No</td>
                            <td>
                                <input type="text" name="txt_labdip_no" id="txt_labdip_no" class="text_boxes" style="width:140px;" />
                            </td>
                             <td>Recipe Description</td>
                            <td>
                                <input type="text" name="txt_recipe_des" id="txt_recipe_des" class="text_boxes" style="width:140px;" />
                            </td>
                            <td class="must_entry_caption" width="110">Batch No</td>
                            <td>
                                <span id="batch_td">
                                	<input type="text" name="txt_batch_no" id="txt_batch_no" class="text_boxes" style="width:70px;" placeholder="Display" disabled />
                                </span>
                                <input type="text" name="txt_batch_weight" id="txt_batch_weight" class="text_boxes_numeric" style="width:58px;" onKeyUp="caculate_tot_liquor()"/>
                            	<input type="hidden" name="txt_batch_id" id="txt_batch_id" style="width:40px;" />
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Company Name</td>
                            <td>
                                <?
                                    echo create_drop_down( "cbo_company_id", 152, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "--Select Company--", 0, "load_drop_down('requires/dyeing_re_process_entry_controller', this.value, 'load_drop_down_location', 'location_td' );load_drop_down('requires/dyeing_re_process_entry_controller', this.value, 'load_drop_down_buyer', 'buyer_td_id' );" );
                                ?>
                            </td>
                            <td>Location</td>
                            <td id="location_td">
                                <?
                                    echo create_drop_down("cbo_location", 152, $blank_array,"", 1,"-- Select Location --", 0,"");
                                ?>
                            </td>
                            <td class="must_entry_caption">Recipe Date</td>
                            <td>
                                <input type="date" name="txt_recipe_date" id="txt_recipe_date" class="datepicker" style="width:140px;" readonly tabindex="6" />
                            </td>
                        </tr>
                        <tr>
                            <td>Order Source</td>
                            <td>
                                <?
                                    echo create_drop_down("cbo_order_source", 152, $order_source,"", 1,"-- Select Source --", $selected,"",1,"","","","");
                                ?>
                            </td>
                            <td>Buyer Name</td>
                            <td id="buyer_td_id">
                                <?
                                   echo create_drop_down( "cbo_buyer_name", 152, $blank_array,"", 1, "-- Select Buyer --", $selected, "",0 );  
                                ?>
                            </td>
                            <td>Booking</td>
                            <td>
                                <input type="text" name="txt_booking_no" id="txt_booking_no" class="text_boxes" style="width:140px;" disabled/>
                                <input type="hidden" name="txt_booking_id" id="txt_booking_id" class="text_boxes" style="width:120px;" />
                            </td>
                        </tr>
                        <tr>
                            <td>Color</td> <!--class="must_entry_caption"-->
                            <td>
                                <input type="text" name="txt_color" id="txt_color" class="text_boxes" value="" style="width:140px;" tabindex="10" disabled />
                                <input type="hidden" name="txt_color_id" id="txt_color_id" class="text_boxes" value="" style="width:120px;"/>
                            </td>
                            <td>Color Range</td>
                            <td>
                                <?
                                    echo create_drop_down("cbo_color_range", 152, $color_range,"", 1,"-- Select --", '','',1);
                                ?>
                            </td>
                            <td>Method</td>
                            <td>
                                <?
                                   echo create_drop_down( "cbo_method", 152, $dyeing_method,"", 1, "--Select Method--", $selected, "",0 );  
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Batch:Liquor Ratio</td>
                            <td colspan="0">
                                <input type="text" name="txt_batch_ratio" id="txt_batch_ratio" class="text_boxes_numeric" value="" style="width:62px;" placeholder="Batch" onKeyUp="caculate_tot_liquor()" /><strong>:</strong><input type="text" name="txt_liquor_ratio" id="txt_liquor_ratio" class="text_boxes_numeric" value="" style="width:62px;" placeholder="Liquor" onKeyUp="caculate_tot_liquor()" />
                            </td>
                            <td>Total Liquor(ltr)</td> 
                            <td>
                                <input type="text" name="txt_liquor" id="txt_liquor" class="text_boxes_numeric" value="" style="width:140px;" readonly disabled />
                                <input type="hidden" name="hide_actual_liquor" id="hide_actual_liquor" />
                            </td>
                            <td>Trims Weight</td>
                            <td>
                                <input type="text" name="txt_trims_weight" id="txt_trims_weight" class="text_boxes_numeric" value="" style="width:140px;" disabled />
                            </td>
                        </tr>
                        <tr>
                            <td>Yarn Lot</td>
                            <td colspan="0">
                                <input type="text" name="txt_yarn_lot" id="txt_yarn_lot" class="text_boxes" value="" style="width:140px;" disabled />
                            </td>
                            <td>Brand</td>
                            <td>
                                <input type="text" name="txt_brand" id="txt_brand" class="text_boxes" value="" style="width:140px;" disabled />
                            </td>
                            <td>Count</td>
                            <td>
                                <input type="text" name="txt_count" id="txt_count" class="text_boxes" value="" style="width:140px;" disabled />
                            </td>
                        </tr>
                        <tr>
                            <td>Order No.</td>
                            <td>
                                <input type="text" name="txt_order" id="txt_order" class="text_boxes" value="" style="width:140px;" disabled />
                            </td>
                            <td>Remarks</td>
                            <td colspan="3">
                                <input type="text" name="txt_remarks" id="txt_remarks" class="text_boxes" value="" style="width:443px;" />
                            </td>
                       </tr>
                    </table>
                </td><td valign="top"><div style="margin-top:20px" id="recipe_items"></div></td></tr></table>
			</fieldset>                
            <fieldset style="width:1230px; margin-top:10px">
            <legend>Item Details</legend>
 				<table cellpadding="0" cellspacing="0" border="0" width="500">
                	<tr>
                    	<td width="150" class="must_entry_caption"><b>Sub Process</b></td>
                    	<td width="250" align="left">						 
							<?
                                echo create_drop_down( "cbo_sub_process", 180, $dyeing_sub_process,"", 1, "-- Select Sub Process --", 0, "reset_div();","0");
                            ?>
                        </td> 
                        <td colspan="3"><input type="button" value="Show Items" name="show" id="show" class="formbuttonplasminus" style="width:100px" onClick="show_details()"/></td>                	</tr>
                </table>
                <div id="list_container_recipe_items" style="margin-top:10px"></div>
            </fieldset> 
            <table width="910">
            	<tr>
                    <td colspan="4" align="center" class="button_container">
						<? 
                        	echo load_submit_buttons($permission,"fnc_recipe_entry", 0,1,"reset_form('recipeEntry_1','list_container_recipe_items*recipe_items_list_view*recipe_items','','','disable_enable_fields(\'cbo_company_id*cbo_dyeing_re_process*txt_recipe_no\',0)');",1);
                        ?> 
                    </td>	  
                </tr>
            </table>
		</form>
        <div id="recipe_items_list_view" style="margin-top:10px"></div>
	</fieldset>
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>