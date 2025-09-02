<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_party_name")
{
	echo create_drop_down( "cbo_party_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "","","","","","",3);
	exit();
}

if ($action=="load_drop_down_party_name_popup")
{
	echo create_drop_down( "cbo_party_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "","","","","","",3);
	exit();
}

if ($action=="payment_receive_list_view")
{
	echo load_html_head_contents("Payment Receive Info","../", 1, 1, $unicode,1,'');
	$data = explode("_",$data);
	?>
	<script>
	</script>
	</head>
	<body>
            <div style="width:100%;">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="857px" class="rpt_table">
                    <thead>
                        <th width="30">SL</th>
                        <th width="100">Bill Type</th>
                        <th width="90">Bill No</th>
                        <th width="70">Bill Issue Year</th>
                        <th width="70">Bill Date</th>                    
                        <th width="100">Balance Bill Amount</th>
                        <th width="100">Current Payment</th>
                        <th width="100">Latest balance</th>
                        <th width="100" class="must_entry_caption">Exchenge Rate</th>
                        <th>Total Amount</th>
                    </thead>
                </table>
            </div>
            <div style="width:860px;max-height:180px; overflow-y:scroll" id="sewing_production_list_view">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="840px" class="rpt_table" id="list_view_payment">
					<?  
						$i=1;
						if($data[1]=="")
						{
							if($db_type==0)
							{
								$group_cond= " group by a.bill_no";
								$year_cond= "year(a.insert_date)as year";
							}
							else if($db_type==2)
							{
								$group_cond= " group by a.id, a.bill_no, a.prefix_no_num, a.insert_date, a.bill_date, b.id, b.process_id";
								$year_cond= "TO_CHAR(a.insert_date,'YYYY') as year";
							}
							
							
							if($data[3]!=0) $bill_type=" and a.process_id='$data[3]'"; else $bill_type="";
							//echo "select a.id, a.bill_no, a.prefix_no_num, $year_cond, a.bill_date, b.id as bill_id, b.process_id, sum(b.amount) as bill_amount from subcon_inbound_bill_mst a, subcon_inbound_bill_dtls b where a.id=b.mst_id and  a.party_id='$data[0]' and b.currency_id='$data[2]' $bill_type $group_cond";
							$sql_result= sql_select("select a.id, a.bill_no, a.prefix_no_num, $year_cond, a.bill_date, b.id as bill_id, b.process_id, sum(b.amount) as bill_amount from subcon_inbound_bill_mst a, subcon_inbound_bill_dtls b where a.id=b.mst_id and  a.party_id='$data[0]' and b.currency_id='$data[2]' $bill_type $group_cond");//,sum(b.amount) as bill_amount
							
							foreach($sql_result as $row)
							{
								if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
	
								$bill_amount=$row[csf('bill_amount')];
								$bill_no_id=$row[csf('bill_no')];
								if($db_type==0)
								{
									$group_cond_ad= "";
								}
								else if($db_type==2)
								{
									$group_cond_ad= " group by id, bill_no";
								}
								
								$result= sql_select("select id, bill_no, sum(total_adjusted) as total_adjust from subcon_payment_receive_dtls where bill_no='$bill_no_id'");
								foreach($result as $inf)
								{
									$total_amount=$inf[csf('total_adjust')];
								}
								if(($bill_amount-$total_amount)>0)
								{
									?>
									<tr id="tr_<?  echo $row[csf('id')]; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" > 
                                        <input type="hidden" name="updateiddtls_<? echo $i; ?>" id="updateiddtls_<? echo $i; ?>" value="" />
                                        <td width="30" align="center"><? echo $i; ?></td>
                                        <td width="100" align="left"><p><? echo $production_process[$row[csf('process_id')]]; ?></p>
                                            <input type="hidden" name="processid_<? echo $i; ?>" id="processid_<? echo $i; ?>" value="<? echo $row[csf('process_id')]; ?>" />
                                        </td>
                                        <td width="90" align="center"><? echo $row[csf('bill_no')]; ?>
                                            <input type="hidden" name="billno_<? echo $i; ?>" id="billno_<? echo $i; ?>" value="<? echo $row[csf('bill_no')]; ?>" />
                                        </td>
                                        <td width="70" align="center"><? echo $row[csf('year')]; ?></td>
                                        <td width="70" align="center"><? echo change_date_format($row[csf('bill_date')]); ?>
                                            <input type="hidden" name="billdate_<? echo $i; ?>" id="billdate_<? echo $i; ?>" value="<? echo $row[csf('bill_date')]; ?>" />
                                        </td>
                                        <td width="100" align="right"><?  echo $bill_amount-$total_amount; ?>
                                            <input type="hidden" name="billamount_<? echo $i; ?>" id="billamount_<? echo $i; ?>" value="<? echo $bill_amount-$total_amount; ?>" />
                                            <?  $total_sum += $bill_amount-$total_amount; ?>
                                        </td>
                                        <td width="100" align="right"><input type="text" name="currentpayment_<? echo $i; ?>" id="currentpayment_<? echo $i; ?>" value=""  class="text_boxes_numeric" style="width:80px" readonly /></td>
                                        <td width="100" align="right"><input type="text" name="latestbalance_<? echo $i; ?>" id="latestbalance_<? echo $i; ?>" value=""  class="text_boxes_numeric" style="width:80px" readonly /></td>
                                        <td width="100" align="right"><input type="text" name="exchengerate_<? echo $i; ?>" id="exchengerate_<? echo $i; ?>" value=""  class="text_boxes_numeric" style="width:80px" onBlur="exchenge_rate_val(this.value)" /></td>
                                        <td width="" align="right"><input type="text" name="exchengamount_<? echo $i; ?>" id="exchengamount_<? echo $i; ?>" value=""  class="text_boxes_numeric" style="width:60px" readonly /></td>
									</tr>
									<?
                                    $i++;
                                }
							}
						}
						else
						{
							if($db_type==0)
							{
								$year_id_cond= "year(insert_date)as year";
							}
							else if($db_type==2)
							{
								$year_id_cond= "TO_CHAR(insert_date,'YYYY') as year";
							}
							//echo "select id, bill_type, bill_no, $year_id_cond, bill_date, bill_amount, total_adjusted, payment_balance, exchenge_rate, exchenge_amount from subcon_payment_receive_dtls where master_id='$data[1]'";
							$sql_result= sql_select("select id, bill_type, bill_no, $year_id_cond, bill_date, bill_amount, total_adjusted, payment_balance, exchenge_rate, exchenge_amount from subcon_payment_receive_dtls where master_id='$data[1]'");
							foreach($sql_result as $row)
							{
								if ($i%2==0)  
									$bgcolor="#E9F3FF";
								else
									$bgcolor="#FFFFFF";
								?>
                                <tr id="tr_<?  echo $row[csf('id')]; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" > 
                                    <td width="30" align="center"><? echo $i; ?></td>
                                    <td width="100" align="left"><p><? echo $production_process[$row[csf('bill_type')]]; ?></p>
                                        <input type="hidden" name="updateiddtls_<? echo $i; ?>" id="updateiddtls_<? echo $i; ?>" value="<?  echo $row[csf('id')]; ?>" />
                                        <input type="hidden" name="processid_<? echo $i; ?>" id="processid_<? echo $i; ?>" value="<? echo $row[csf('bill_type')]; ?>" />
                                    </td>
                                    <td width="90" align="center"><? echo $row[csf('bill_no')]; ?>
                                        <input type="hidden" name="billno_<? echo $i; ?>" id="billno_<? echo $i; ?>" value="<? echo $row[csf('bill_no')]; ?>" />
                                    </td>
                                    <td width="70" align="center"><? echo $row[csf('year')]; ?></td>
                                    <td width="70" align="center"><? echo change_date_format($row[csf('bill_date')]); ?>
                                        <input type="hidden" name="billdate_<? echo $i; ?>" id="billdate_<? echo $i; ?>" value="<? echo $row[csf('bill_date')]; ?>" />
                                    </td>
                                    <td width="100" align="right"><? echo $row[csf('bill_amount')]; ?>&nbsp;
                                        <input type="hidden" name="billamount_<? echo $i; ?>" id="billamount_<? echo $i; ?>" value="<? echo $row[csf('bill_amount')]; ?>" />
                                        <?  $total_sum += $row[csf('bill_amount')];?>
                                    </td>
                                    <td width="100" align="right"><input type="text" name="currentpayment_<? echo $i; ?>" id="currentpayment_<? echo $i; ?>" value="<? echo $row[csf('total_adjusted')]; ?>"  class="text_boxes_numeric" style="width:80px;" readonly /></td>
                                    <? $total_pay += $row[csf('total_adjusted')];?>
                                    <td width="100" align="right"><?  ?><input type="text" name="latestbalance_<? echo $i; ?>" id="latestbalance_<? echo $i; ?>" value="<? echo $row[csf('payment_balance')]; ?>"  class="text_boxes_numeric" style="width:80px;" readonly /></td>
                                    <td width="100" align="right"><input type="text" name="exchengerate_<? echo $i; ?>" id="exchengerate_<? echo $i; ?>" value="<? echo $row[csf('exchenge_rate')]; ?>"  class="text_boxes_numeric" style="width:80px" onBlur="exchenge_rate_val(this.value)" /></td>
                                    <td width="" align="right"><input type="text" name="exchengamount_<? echo $i; ?>" id="exchengamount_<? echo $i; ?>" value="<? echo $row[csf('exchenge_amount')]; ?>"  class="text_boxes_numeric" style="width:60px" readonly /></td>
                                </tr>
								<?
                                $i++;
							}	
						}
						?>
                        <tr>
                            <td colspan="5"></td>
                            <td width="100" align="right">
                                <input type="text" style="text-align:right;width:80px;" name="total_bill" id="total_bill" class="text_boxes_numeric" value="<? echo $total_sum; ?>" />
                            </td>
                            <td width="100" align="right">
                                <input type="text" style="text-align:right;width:80px;" name="total_payment" id="total_payment" class="text_boxes_numeric" value="<? echo $total_pay; ?>" />
                            </td>
                            <td colspan="3"></td>
                        </tr>
                    </table>
                    </div>
                    <table width="840px">
                        <tr>
                            <td colspan="10" align="center" class="button_container">
								<? 
									echo load_submit_buttons($permission,"fnc_payment_receive",0,0,"reset_form('paymentreceive_1','payment_receive_list_view','','','')",1);
                                ?> 
                            </td>
                        </tr>  
                    </table>
            </div>
        </body>           
		<script src="../includes/functions_bottom.js" type="text/javascript"></script>
        </html>
	<?
	exit();
}

if ($action=="receive_no_popup")
{
	echo load_html_head_contents("Payment Recive Info","../../", 1, 1, $unicode,'','');
	$ex_data=explode('_',$data);
	?>
	<script>
		function js_set_value(id)
		{ 
			document.getElementById('payment_id').value=id;
			parent.emailwindow.hide();
		}
	</script>
	</head>
	<body>
        <div align="center" style="width:100%;" >
        <form name="paymentreceive_2"  id="paymentreceive_2" autocomplete="off">
            <table width="690" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
                <thead>                	 
                    <th width="150">Company Name</th>
                    <th width="150">Party Name</th>
                    <th width="80">System ID</th>
                    <th width="170">Date Range</th>
                    <th><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:70px;" /></th>           
                </thead>
                <tbody>
                    <tr>
                        <td> <input type="hidden" id="payment_id">  
							<?   
								echo create_drop_down( "cbo_company_id", 150, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name",1, "-- Select Company --", $ex_data[0],"load_drop_down( 'payment_receive_controller', this.value, 'load_drop_down_party_name_popup', 'party_td' );",0 );
                            ?>
                        </td>
                        <td id="party_td">
							<?
								echo create_drop_down( "cbo_party_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$ex_data[0]' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $ex_data[1], "","","","","","",3);
                            ?> 
                        </td>
                            <td>
                                <input type="text" name="txt_search_common" id="txt_search_common" class="text_boxes_numeric" style="width:75px" />
                            </td>
                        <td align="center">
                            <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:60px">
                            <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:60px">
                        </td> 
                        <td align="center">
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_party_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_search_common').value, 'payment_receive_list_view_popup', 'search_div', 'payment_receive_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:70px;" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" align="center" height="40" valign="middle">
							<? echo load_month_buttons(1);  ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" align="center" valign="top" id=""><div id="search_div"></div></td>
                    </tr>
                </tbody>
            </table>    
        </form>
        </div>
	</body>           
	<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
	exit();
}

if($action=="payment_receive_list_view_popup")
{
	$data=explode('_',$data);
	if ($data[0]!=0) $company_name=" and company_id='$data[0]'"; else { echo "Please Select Company First."; die; }
	if ($data[1]!=0) $party_name=" and party_name='$data[1]'"; else { echo "Please Select Party First."; die; }
	if ($data[2]!="" &&  $data[3]!="") $receipt_date = "and receipt_date between '".change_date_format($data[2], "mm-dd-yyyy", "/",1)."' and '".change_date_format($data[3], "mm-dd-yyyy", "/",1)."'"; else $receipt_date="";
	if ($data[4]!='') $rec_id_cond=" and prefix_no_num='$data[4]'"; else $rec_id_cond="";
	
	$company_id=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$party_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name');
	
	if($db_type==0)
	{
		$year_cond= "year(insert_date)as year";
	}
	else if($db_type==2)
	{
		$year_cond= "TO_CHAR(insert_date,'YYYY') as year";
	}
	$arr=array (2=>$party_arr,3=>$production_process,5=>$instrument_payment,6=>$bill_for);
	
	$sql= "select id, receive_no, prefix_no_num, $year_cond, company_id, party_name, bill_type, receipt_date, instrument_id, net_amount from subcon_payment_receive_mst where status_active=1 $company_name $party_name $receipt_date $rec_id_cond ";
	
	echo  create_list_view("list_view", "Receive No,Year,Party,Process,Receipt Data,Instrument Id,Net Amount", "70,70,100,100,100,100,150","690","250",0, $sql , "js_set_value", "id", "", 1, "0,0,party_name,bill_type,0,instrument_id,0", $arr , "prefix_no_num,year,party_name,bill_type,receipt_date,instrument_id,net_amount", "payment_receive_controller","",'0,0,0,0,3,0,2');
	exit();
}

if($action=="load_php_data_to_form_payment")
{
	$nameArray= sql_select("select id,receive_no,company_id,party_name,bill_type,receipt_date,instrument_id,currency_id,net_amount,adjustment_type,adjusted_amount,bank_name,instrument_date,instrument_no from subcon_payment_receive_mst where id='$data'");
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('txt_system_id').value 						= '".$row[csf("receive_no")]."';\n";
		echo "document.getElementById('cbo_company_id').value 						= '".$row[csf("company_id")]."';\n";
		echo "load_drop_down( 'requires/payment_receive_controller', document.getElementById('cbo_company_id').value, 'load_drop_down_party_name', 'party_td' );\n";
		echo "document.getElementById('cbo_party_name').value						= '".$row[csf("party_name")]."';\n";
		echo "document.getElementById('cbo_bill_type').value						= '".$row[csf("bill_type")]."';\n";  
		echo "document.getElementById('txt_receipt_date').value 					= '".change_date_format($row[csf("receipt_date")])."';\n";   
		echo "document.getElementById('cbo_instrument').value						= '".$row[csf("instrument_id")]."';\n"; 
		echo "document.getElementById('cbo_currency').value							= '".$row[csf("currency_id")]."';\n";
		echo "document.getElementById('text_net_amount').value						= '".$row[csf("net_amount")]."';\n";
		echo "document.getElementById('cbo_adjustment_type').value					= '".$row[csf("adjustment_type")]."';\n";
		echo "document.getElementById('text_adjust_amount').value					= '".$row[csf("adjusted_amount")]."';\n";
		echo "document.getElementById('text_bank_name').value						= '".$row[csf("bank_name")]."';\n"; 
		echo "document.getElementById('text_instrument_date').value					= '".$row[csf("instrument_date")]."';\n"; 
		echo "document.getElementById('text_instrument_no').value					= '".$row[csf("instrument_no")]."';\n"; 
	    echo "document.getElementById('update_id').value            				= '".$row[csf("id")]."';\n";
	}
	exit();
}

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	if ($operation==0)   // Insert Here========================================================================================delivery_id
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		if (is_duplicate_field( "master_id", "subcon_payment_receive_dtls", "master_id=$update_id" )==1)
		{
			echo "11**".str_replace("'",'',$update_id)."**".str_replace("'",'',$txt_system_id); 
			die;			
		}
		if($db_type==0)
		{
			$year_cond=" and YEAR(insert_date)";	
		}
		else if($db_type==2)
		{
			$year_cond=" and TO_CHAR(insert_date,'YYYY')";	
		}
		$new_system_id=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', '', date("Y",time()), 5, "select prefix_no, prefix_no_num from subcon_payment_receive_mst where company_id=$cbo_company_id and bill_type=$cbo_bill_type $year_cond=".date('Y',time())." order by id desc ", "prefix_no", "prefix_no_num" ));
		if(str_replace("'",'',$update_id)=="")
		{
			$id=return_next_id( "id", "subcon_payment_receive_mst", 1 ) ; 	
			$field_array="id,prefix_no,prefix_no_num,receive_no,company_id,party_name,bill_type,receipt_date,instrument_id,currency_id,net_amount,adjustment_type,adjusted_amount,bank_name,instrument_date,instrument_no,inserted_by,insert_date";
			$data_array="(".$id.",'".$new_system_id[1]."','".$new_system_id[2]."','".$new_system_id[0]."',".$cbo_company_id.",".$cbo_party_name.",".$cbo_bill_type.",".$txt_receipt_date.",".$cbo_instrument.",".$cbo_currency.",".$text_net_amount.",".$cbo_adjustment_type.",".$text_adjust_amount.",".$text_bank_name.",".$text_instrument_date.",".$text_instrument_no.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
			//echo "INSERT INTO subcon_payment_receive_mst(".$field_array.") VALUES ".$data_array; 
			$rID=sql_insert("subcon_payment_receive_mst",$field_array,$data_array,0);
			$return_no=$new_system_id[0];
		}
		else
		{
			$id=str_replace("'",'',$update_id);
			$field_array="receive_no*company_id*party_name*bill_type*receipt_date*instrument_id*currency_id*net_amount*adjustment_type*adjusted_amount*bank_name*instrument_date*instrument_no*updated_by*update_date";
			$data_array="".$txt_system_id."*".$cbo_company_id."*".$cbo_party_name."*".$cbo_bill_type."*".$txt_receipt_date."*".$cbo_instrument."*".$cbo_currency."*".$text_net_amount."*".$cbo_adjustment_type."*".$text_adjust_amount."*".$text_bank_name."*".$text_instrument_date."*".$text_instrument_no."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
			$rID=sql_update("subcon_payment_receive_mst",$field_array,$data_array,"id",$update_id,0);
			$return_no=str_replace("'",'',$txt_system_id);
		}
		$id1=return_next_id( "id", "subcon_payment_receive_dtls",1);
		$field_array1 ="id,master_id,bill_type,bill_no,bill_date,bill_amount,total_adjusted,payment_balance,exchenge_rate,exchenge_amount,inserted_by,insert_date"; 
		$add_comma=0;
		for($i=1; $i<=$tot_row; $i++)
		{
			$bill_type="processid_".$i;
			$bill_no="billno_".$i;
			$bill_date="billdate_".$i;
			$bill_amount="billamount_".$i;
			$total_adjustment="currentpayment_".$i;
			$latest_balance="latestbalance_".$i;
			$ex_rate="exchengerate_".$i;
			$ex_amount="exchengamount_".$i;
			$updateid_dtls="updateiddtls_".$i;
			
			if(str_replace("'",'',$$updateid_dtls)=="")  
			{
				if(str_replace("'",'',$$total_adjustment)!=="")  
				{
					if ($add_comma!=0) $data_array1 .=",";
					$data_array1 .="(".$id1.",".$id.",".$$bill_type.",".$$bill_no.",".$$bill_date.",".$$bill_amount.",".$$total_adjustment.",".$$latest_balance.",".$$ex_rate.",".$$ex_amount.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
					$id1=$id1+1;
					$add_comma++;
				}
			}
		}
		if($data_array1!="")
		{
			//echo "insert into subcon_payment_receive_dtls (".$field_array1.") values ".$data_array1;
			$rID1=sql_insert("subcon_payment_receive_dtls",$field_array1,$data_array1,1);
		}
		
		if($db_type==0)
		{
			if($rID && $rID1)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		if($db_type==2)
		{
			if($rID && $rID1)
			{
				oci_commit($con);
				echo "0**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}	
		
		disconnect($con);
		die;
	}
	else if ($operation==1)   // Update Here=============================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$id=str_replace("'",'',$update_id);
		$field_array="receive_no*company_id*party_name*bill_type*receipt_date*instrument_id*currency_id*net_amount*adjustment_type*adjusted_amount*bank_name*instrument_date*instrument_no*updated_by*update_date";
		$data_array="".$txt_system_id."*".$cbo_company_id."*".$cbo_party_name."*".$cbo_bill_type."*".$txt_receipt_date."*".$cbo_instrument."*".$cbo_currency."*".$text_net_amount."*".$cbo_adjustment_type."*".$text_adjust_amount."*".$text_bank_name."*".$text_instrument_date."*".$text_instrument_no."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		$rID=sql_update("subcon_payment_receive_mst",$field_array,$data_array,"id",$update_id,1);
		$return_no=str_replace("'",'',$txt_system_id);
		
		$id1=return_next_id( "id", "subcon_payment_receive_dtls",1);
		$field_array1 ="id,master_id,bill_type,bill_no,bill_date,bill_amount,total_adjusted,payment_balance,exchenge_rate,exchenge_amount,inserted_by,insert_date"; 
		$field_array_up ="bill_type*bill_no*bill_date*bill_amount*total_adjusted*payment_balance*exchenge_rate*exchenge_amount*updated_by*update_date";
		$add_comma=0;
		for($i=1; $i<=$tot_row; $i++)
		{
			$bill_type="processid_".$i;
			$bill_no="billno_".$i;
			$bill_date="billdate_".$i;
			$bill_amount="billamount_".$i;
			$total_adjustment="currentpayment_".$i;
			$latest_balance="latestbalance_".$i;
			$ex_rate="exchengerate_".$i;
			$ex_amount="exchengamount_".$i;
			$updateid_dtls="updateiddtls_".$i;
				
			if(str_replace("'",'',$$updateid_dtls)=="")  
			{ 
				if ($add_comma!=0) $data_array1 .=",";
				$data_array1 .="(".$id1.",".$id.",".$$bill_type.",".$$bill_no.",".$$bill_date.",".$$bill_amount.",".$$total_adjustment.",".$$latest_balance.",".$$ex_rate.",".$$ex_amount.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id1=$id1+1;
				$add_comma++;
			}
			else
			{
				$id_arr[]=str_replace("'",'',$$updateid_dtls);
				$data_array_up[str_replace("'",'',$$updateid_dtls)] =explode("*",("".$$bill_type."*".$$bill_no."*".$$bill_date."*".$$bill_amount."*".$$total_adjustment."*".$$latest_balance."*".$$ex_rate."*".$$ex_amount."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
			}
		}
		$rID1=execute_query(bulk_update_sql_statement("subcon_payment_receive_dtls", "id",$field_array_up,$data_array_up,$id_arr ));
		if($data_array1!="")
		{
			//echo "insert into subcon_inbound_bill_dtls (".$field_array1.") values ".$data_array1;
			$rID1=sql_insert("subcon_payment_receive_dtls",$field_array1,$data_array1,0);
		}
			
		if($db_type==0)
		{
			if($rID && $rID1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		if($db_type==2)
		{
			if($rID && $rID1)
			{
				oci_commit($con);
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}		
		
		disconnect($con);
		die;
	}
	else if ($operation==2)  //Delete here======================================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
	}
}
?>
