<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//--------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------



//item search------------------------------//
if($action=="item_description_search")
{		  
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	?>
    <script>
		
		var selected_id = new Array;
		var selected_name = new Array;
		var selected_no = new Array;
		
    	function check_all_data() {
			var tbl_row_count = document.getElementById( 'list_view' ).rows.length;
			tbl_row_count = tbl_row_count - 0;
			for( var i = 1; i <= tbl_row_count; i++ ) {
				var onclickString = $('#tr_' + i).attr('onclick');
				var paramArr = onclickString.split("'");
				var functionParam = paramArr[1];
				js_set_value( functionParam );
				
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) { 
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( strCon ) 
		{
				var splitSTR = strCon.split("_");
				var str = splitSTR[0];
				var selectID = splitSTR[1];
				var selectDESC = splitSTR[2];
				
				toggle( document.getElementById( 'tr_' + str ), '#FFFFCC' );
				
				if( jQuery.inArray( selectID, selected_id ) == -1 ) {
					selected_id.push( selectID );
					selected_name.push( selectDESC );
					selected_no.push(str);					
				}
				else {
					for( var i = 0; i < selected_id.length; i++ ) {
						if( selected_id[i] == selectID ) break;
					}
					selected_id.splice( i, 1 );
					selected_name.splice( i, 1 ); 
					selected_no.splice( i, 1 );
				}
				var id = ''; var name = ''; var job = ''; var num='';
				for( var i = 0; i < selected_id.length; i++ ) {
					id += selected_id[i] + ',';
					name += selected_name[i] + ',';
					num += selected_no[i] + ','; 
				}
				id 		= id.substr( 0, id.length - 1 );
				name 	= name.substr( 0, name.length - 1 );
				num 	= num.substr( 0, num.length - 1 ); 
				
				$('#txt_selected_id').val( id );
				$('#txt_selected').val( name ); 
				$('#txt_selected_no').val( num );
		}
    </script>
    <?
	extract($_REQUEST);
	$sql = "select id,product_name_details from product_details_master where company_id=$company and item_category_id=1"; 
	//echo $sql;
	echo create_list_view("list_view", "Item Description","400","600","310",0, $sql , "js_set_value", "id,product_name_details", "", 1, "0", $arr, "product_name_details", "","setFilterGrid('list_view',-1)","0","",1) ;	
	echo "<input type='hidden' id='txt_selected_id' />";
	echo "<input type='hidden' id='txt_selected' />";
	echo "<input type='hidden' id='txt_selected_no' />";
	
	?>
     <script language="javascript" type="text/javascript">
	var style_no='<? echo $txt_produc_no;?>';
	var style_id='<? echo $txt_produc_id;?>';
	var style_des='<? echo $txt_product;?>';
	//alert(style_id);
	if(style_no!="")
	{
		style_no_arr=style_no.split(",");
		style_id_arr=style_id.split(",");
		style_des_arr=style_des.split(",");
		var str_ref="";
		for(var k=0;k<style_no_arr.length; k++)
		{
			str_ref=style_no_arr[k]+'_'+style_id_arr[k]+'_'+style_des_arr[k];
			js_set_value(str_ref);
		}
	}
	</script>
    <?
	exit();
}

//report generated here--------------------//
if($action=="generate_report")
{ 
	 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	//print $company; $txt_pay_date=date("j-M-Y",strtotime($txt_pay_date));
	$search_cond="";
	if($db_type==0)
	{
 		if( $from_date!="" && $to_date!="" ) $search_cond .= " and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."'";
	}
	else
	{
		if( $from_date!="" && $to_date!="" ) $search_cond .= " and a.transaction_date  between '".date("j-M-Y",strtotime($from_date))."' and '".date("j-M-Y",strtotime($to_date))."'";
	}
	
	$lot=str_replace("'","",trim($txt_lot_no));
	if(str_replace("'","",trim($txt_lot_no))!="") $search_string=" and b.lot='$lot'"; else $search_string="";

 	//library array-------------------
	$companyArr = return_library_array("select id,company_name from lib_company where status_active=1 and is_deleted=0","id","company_name"); 
	$supplierArr = return_library_array("select id,supplier_name from lib_supplier where status_active=1 and is_deleted=0","id","supplier_name"); 
 	 
 	// receive MRR array------------------------------------------------
	$sql_receive_mrr = "select a.id as trid, a.transaction_type,b.recv_number 
			from inv_transaction a, inv_receive_master b
			where a.prod_id in ($txt_product_id) and a.mst_id=b.id and a.transaction_type in (1,4) and a.item_category=1"; 
	$result_rcv = sql_select($sql_receive_mrr);
	$receiveMRR=array();
	$trWiseReceiveMRR=array();
	foreach($result_rcv as $row)
	{
		$receiveMRR[$row[csf("trid")].$row[csf("transaction_type")]] = $row[csf("recv_number")];
		$trWiseReceiveMRR[$row[csf("trid")]] = $row[csf("recv_number")];
	}
	
	
	// issue MRR array------------------------------------------------		
	$sql_issue_mrr = "select a.id as trid,a.transaction_type,b.issue_number,b.issue_purpose
			from inv_transaction a, inv_issue_master b
			where a.prod_id in ($txt_product_id) and a.mst_id=b.id and a.transaction_type in (2,3) and a.item_category=1";		 
	$result_iss = sql_select($sql_issue_mrr);
	$issueMRR=array();$issuePupose=array();
	foreach($result_iss as $row)
	{
		$issueMRR[$row[csf("trid")].$row[csf("transaction_type")]] = $row[csf("issue_number")];
		$issuePupose[$row[csf("trid")]] = $yarn_issue_purpose[$row[csf("issue_purpose")]]; 
	} 
	 
	 
	// var_dump($issueMRR);
	// var_dump($issuePupose);
	
	//array join or merge here ------------- do not delete or change
	$mrrArray = array();
	$mrrArray = $receiveMRR+$issueMRR; 
	
	//var_dump($mrrArray);
	
	if($cbo_method==0) //average rate #########################################################################
	{ 
		
		//Master Query---------------------------------------------------- 
		/*$sql = "select a.*, b.product_name_details,b.unit_of_measure,b.lot,c.knit_dye_source,c.knit_dye_company,c.issue_purpose
				from inv_transaction a left join inv_issue_master c on a.mst_id=c.id and a.transaction_type in (2,3), product_details_master b
				where a.prod_id in ($txt_product_id) and a.prod_id=b.id and a.item_category=1 $search_cond order by a.transaction_date,a.prod_id ASC";*/ 
		if( $from_date!="" && $to_date!="" ) 
		{
			if($db_type==2) $from_date=date("j-M-Y",strtotime($from_date)); 
			if($db_type==0) $from_date=change_date_format($from_date, 'yyyy-mm-dd'); 
			//for opening balance
			$sqlTR = "select  prod_id, SUM(CASE WHEN transaction_type in (1,4) THEN cons_quantity ELSE 0 END) as receive,
			SUM(CASE WHEN transaction_type in (2,3) THEN cons_quantity ELSE 0 END) as issue,
			SUM(CASE WHEN transaction_type in (1,4) THEN cons_amount ELSE 0 END) as rcv_balance,
			SUM(CASE WHEN transaction_type in (2,3) THEN cons_amount ELSE 0 END) as iss_balance
			from inv_transaction
			where transaction_date < '".$from_date."' and status_active=1 and is_deleted=0 group by prod_id";
			$trResult = sql_select($sqlTR);
		}
		$opning_bal_arr=array();
		foreach($trResult as $row)
		{
			$opning_bal_arr[$row[csf("prod_id")]]["prod_id"]=$row[csf("prod_id")];
			$opning_bal_arr[$row[csf("prod_id")]]["receive"]=$row[csf("receive")];
			$opning_bal_arr[$row[csf("prod_id")]]["issue"]=$row[csf("issue")];
			$opning_bal_arr[$row[csf("prod_id")]]["rcv_balance"]=$row[csf("rcv_balance")];
			$opning_bal_arr[$row[csf("prod_id")]]["iss_balance"]=$row[csf("iss_balance")];
		}
		//var_dump($opning_bal_arr);die;
				
		$sql = "select a.id, a.prod_id, a.transaction_date, a.transaction_type, a.cons_quantity, a.cons_rate, a.cons_amount, b.product_name_details, b.unit_of_measure, b.lot, c.knit_dye_source, c.knit_dye_company, c.issue_purpose
				from inv_transaction a left join inv_issue_master c on a.mst_id=c.id and a.transaction_type in (2,3), product_details_master b 
				where a.prod_id in ($txt_product_id) and a.prod_id=b.id $search_string and a.item_category=1 $search_cond order by  a.prod_id, a.id ASC";		
						 
		//echo $sql;die;
		$result = sql_select($sql);	
		$checkItemArr=array();
		$balQnty=$balValue=array(); 
		$rcvQnty=$rcvValue=$issQnty=$issValue=0;
		$i=1;
		ob_start();	
		?>
    	
        <div> 
			<table style="width:1350px" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_header_1" > 
            	<thead>
                	<tr class="form_caption" style="border:none;">
                        <td colspan="15" align="center" style="border:none;font-size:16px; font-weight:bold" >Yarn Item Ledger </td> 
                    </tr>
                    <tr style="border:none;">
                            <td colspan="15" align="center" style="border:none; font-size:14px;">
                                Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                            </td>
                    </tr>
                    <tr style="border:none;">
                            <td colspan="15" align="center" style="border:none;font-size:12px; font-weight:bold">
                                <? if($from_date!="" || $to_date!="")echo "From ".change_date_format($from_date)." To ".change_date_format($to_date)."" ;?>
                            </td>
                    </tr>
                    <tr>
                        <td colspan="6">&nbsp;</td>
                        <td colspan="9" align="center"><b>Weighted Average Method</b></td>
                    </tr> 
                    <tr>
                        <th width="50" rowspan="2">SL</th>
                        <th width="80" rowspan="2">Trans Date</th>
                        <th width="120" rowspan="2">Trans Ref No</th>
                        <th width="100" rowspan="2">Trans Type</th>
                        <th width="100" rowspan="2">Purpose</th>
                        <th width="100" rowspan="2">Trans With</th>
                        <th width="" colspan="3">Receive</th>
                        <th width="" colspan="3">Issue</th>
                        <th width="" colspan="3">Balance</th>                    
                    </tr>
                    <tr>
                      <th width="80">Qnty</th>
                      <th width="60">Rate</th>
                      <th width="110">Value</th>
                      <th width="80">Qnty</th>
                      <th width="60">Rate</th>
                      <th width="110">Value</th>
                      <th width="80">Qnty</th>
                      <th width="60">Rate</th>
                      <th width="">Value</th>
                  </tr>
                </thead>
           </table>  
          <div style="width:1370px; overflow-y:scroll; max-height:250px" id="scroll_body" > 
          	<table style="width:1350px" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_body"  >   
						<?		$m=1;$product_id_arr=array();$k=1;
					
							foreach($result as $row)
							{
								$pro_id=$row[csf("prod_id")];
								 
								//check items new or not and print product description-------------------
								if(!in_array($row[csf("prod_id")],$checkItemArr))
								{
									
									if($i!=1) // product wise sum/total here------------
									{
										?>                                
										<tr class="tbl_bottom">
											<td colspan="6" align="right">Total</td>
											<td><? echo number_format($rcvQnty,2); ?></td><td></td><td><? echo number_format($rcvValue,2); ?></td>
											<td><? echo number_format($issQnty,2); ?></td><td></td><td><? echo number_format($issValue,2); ?></td>                                    
											<td>&nbsp;</td><td></td><td>&nbsp;</td>
										</tr>
										
										<!-- product wise herder -->
										<thead>
											<tr>
												<td colspan="9"><b>Product ID : <? echo $row[csf("prod_id")]." , ".$row[csf("product_name_details")].", Lot#".$row[csf("lot")].", UOM#".$unit_of_measurement[$row[csf("unit_of_measure")]]; ?></b></td>
												<td colspan="6" align="center">&nbsp;</td>
											</tr>
										</thead>
										<!-- product wise herder END -->
										<?
									}
									
									
									//opening balance query-----------
									/*if( $from_date!="" && $to_date!="" ) 
									{
										if($db_type==2) $from_date=date("j-M-Y",strtotime($from_date)); 
										if($db_type==0) $from_date=change_date_format($from_date, 'yyyy-mm-dd'); 
										//for opening balance
										$sqlTR = "select prod_id, SUM(CASE WHEN transaction_type in (1,4) THEN cons_quantity ELSE 0 END) as receive,
										SUM(CASE WHEN transaction_type in (2,3) THEN cons_quantity ELSE 0 END) as issue,
										SUM(CASE WHEN transaction_type in (1,4) THEN cons_amount ELSE 0 END) as rcv_balance,
										SUM(CASE WHEN transaction_type in (2,3) THEN cons_amount ELSE 0 END) as iss_balance
										from inv_transaction
										where prod_id in ($pro_id) and transaction_date < '".$from_date."' and status_active=1 and is_deleted=0 group by prod_id,id";
										$trResult = sql_select($sqlTR);
									}*/
								//echo $sqlTR ;die;		
								
									$flag=0;
									$opening_qnty=$opening_balance=$opening_rate=0;
									if($opning_bal_arr[$pro_id]['prod_id']!="")
									{
									?>
									
										<tr style="background-color:#FFFFCC">
											<td colspan="12" align="right"><b>Opening Balance</b></td>  
											<?
											$opening_qnty = $opning_bal_arr[$pro_id]['receive']- $opning_bal_arr[$pro_id]['issue'];
											$opening_balance = $opning_bal_arr[$pro_id]['rcv_balance'] - $opning_bal_arr[$pro_id]['iss_balance'];
											$opening_rate = $opening_balance/$opening_qnty;
											?>
											<td width="80" align="right"><? echo number_format($opening_qnty,2); ?></td>
											<td width="60" align="right"><? echo number_format($opening_rate,2); ?></td>
											<td width="" align="right"><? echo number_format($opening_balance,2); ?></td>              
										</tr>
										
										<?
										$balQnty[$opning_bal_arr[$pro_id]['prod_id']] = $opening_qnty;
										$balValue [$opning_bal_arr[$pro_id]['prod_id']]= $opening_balance;
										
										$flag=1;
										$opening_qnty=0;
										$opening_balance=0;
									} // end opening balance foreach 	
									
									$checkItemArr[$row[csf("prod_id")]]=$row[csf("prod_id")];
									$rcvQnty=$rcvValue=$issQnty=$issValue=0; // initialize variable
									//$balQnty=$balValue=0;	
									$total_balQnty=0;$total_balValue=0;								
							
								}
								//var_dump($balQnty);							
								
								//print product name details header---------------------------
								if($i==1)
								{
									?> 
                                    <thead>
										<tr>
											<td colspan="9"><b>Product ID : <? echo $row[csf("prod_id")]." , ".$row[csf("product_name_details")].", Lot#".$row[csf("lot")].", UOM#".$unit_of_measurement[$row[csf("unit_of_measure")]]; ?></b></td>
											<td colspan="6" align="center"></td>
										</tr>
									</thead> 
									<?
								}
								//print product name details header END -------------------------	
								
								
								/*if($flag==1) // adjust opening balance
								{
									$balQnty = $balQnty+$opening_qnty;
									$balValue = $balValue+$opening_balance;
								}
								else
								{
									$flag=0;
								}*/
								
								
								if ($i%2==0)$bgcolor="#E9F3FF";	else $bgcolor="#FFFFFF"; 
								if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) 
									$stylecolor='style="color:#A61000"';
								else
									$stylecolor='style="color:#000000"';
									//var_dump($balQnty); 
									/*if(!in_array($row[csf("prod_id")],$each_pro_id))
									{*/
								if(!in_array($row[csf("prod_id")],$product_id_arr))
								{										
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									<td width="50"><? echo $i; ?></td>								
									<td width="80"><? echo $row[csf("transaction_date")]; ?></td>                                 
									<td width="120"><p><? echo $mrrArray[$row[csf("id")].$row[csf("transaction_type")]]; ?></p></td>
									<td width="100"><p><? echo $transaction_type[$row[csf("transaction_type")]]; ?></p></td>
									<td width="100"><p><? echo $issuePupose[$row[csf("id")]]; ?></p></td>
                                    
									<? 										
										if($row[csf("knit_dye_source")]==1)
                                            $transactionWith =  $companyArr[$row[csf("knit_dye_company")]]; 
                                        else  	
                                            $transactionWith =  $supplierArr[$row[csf("knit_dye_company")]];
 									?>
                                    
                                    <td width="100"><p><? echo $transactionWith; ?></p></td> 
                                    <td width="80" align="right"><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_quantity")],2); ?></td>
									<td width="60" align="right"><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_rate")],2); ?></td>
									<td width="110" align="right"><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_amount")],2); ?></td>              
									
									<td width="80" align="right"><? if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) echo number_format($row[csf("cons_quantity")],2); ?></td>
									<td width="60" align="right"><? if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) echo number_format($row[csf("cons_rate")],2); ?></td>
									<td width="110" align="right"><? if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) echo number_format($row[csf("cons_amount")],2); ?></td>
									<?
									$each_pro_id=array();
										
																										
										if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) $total_balQnty =$balQnty[$row[csf("prod_id")]]+ $row[csf("cons_quantity")]; 
										if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) $total_balQnty =$balQnty[$row[csf("prod_id")]]-$row[csf("cons_quantity")]; 
										
										if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4)  $total_balValue =$balValue[$row[csf("prod_id")]]+ $row[csf("cons_amount")];
										if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3)  $total_balValue =$balValue[$row[csf("prod_id")]]- $row[csf("cons_amount")];
										
										//if($m==1) $total_balQnty= $total_balQnty+$balQnty[$row[csf("prod_id")]]; else $total_balQnty+=$total_balQnty;
										//if($m==1) $total_balValue= $total_balValue+$balValue[$row[csf("prod_id")]]; else $total_balValue+=$total_balValue;
							?> 
							<td width="80" align="right"><? echo number_format($total_balQnty,2); ?></td>
							<td width="60" align="right"><? echo number_format($total_balValue/$total_balQnty,2); ?></td>
							<td width="" align="right"><? echo number_format($total_balValue,2); ?></td>              
							</tr>
							
							<?
								$k++; 
								$product_id_arr[]=$row[csf("prod_id")];
						
								}
								else
								{
								?>
                                <tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									<td width="50"><? echo $i; ?></td>								
									<td width="80"><? echo $row[csf("transaction_date")]; ?></td>                                 
									<td width="120"><p><? echo $mrrArray[$row[csf("id")].$row[csf("transaction_type")]]; ?></p></td>
									<td width="100"><p><? echo $transaction_type[$row[csf("transaction_type")]]; ?></p></td>
									<td width="100"><p><? echo $issuePupose[$row[csf("id")]]; ?></p></td>
                                    
									<? 										
										if($row[csf("knit_dye_source")]==1)
                                            $transactionWith =  $companyArr[$row[csf("knit_dye_company")]]; 
                                        else  	
                                            $transactionWith =  $supplierArr[$row[csf("knit_dye_company")]];
 									?>
                                    
                                    <td width="100"><p><? echo $transactionWith; ?></p></td> 
                                    <td width="80" align="right"><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_quantity")],2); ?></td>
									<td width="60" align="right"><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_rate")],2); ?></td>
									<td width="110" align="right"><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_amount")],2); ?></td>              
									
									<td width="80" align="right"><? if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) echo number_format($row[csf("cons_quantity")],2); ?></td>
									<td width="60" align="right"><? if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) echo number_format($row[csf("cons_rate")],2); ?></td>
									<td width="110" align="right"><? if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) echo number_format($row[csf("cons_amount")],2); ?></td>
									<?
									$each_pro_id=array();
										
																										
										if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) $total_balQnty +=$row[csf("cons_quantity")]; 
										if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) $total_balQnty -=$row[csf("cons_quantity")]; 
										
										if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4)  $total_balValue += $row[csf("cons_amount")];
										if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3)  $total_balValue -= $row[csf("cons_amount")];
										
										//if($m==1) $total_balQnty= $total_balQnty+$balQnty[$row[csf("prod_id")]]; else $total_balQnty+=$total_balQnty;
										//if($m==1) $total_balValue= $total_balValue+$balValue[$row[csf("prod_id")]]; else $total_balValue+=$total_balValue;
							?> 
							<td width="80" align="right"><? echo number_format($total_balQnty,2); ?></td>
							<td width="60" align="right"><? echo number_format($total_balValue/$total_balQnty,2); ?></td>
							<td width="" align="right"><? echo number_format($total_balValue,2); ?></td>              
							</tr>
                                
                                
                                <?
								}
								
								
									//$total_balQnty=0;
									//$total_balValue=0;
											
							$i++;
							
							//total sum START-----------------------
							if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) $rcvQnty += $row[csf("cons_quantity")];
							if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) $rcvValue += $row[csf("cons_amount")];
							
							if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) $issQnty += $row[csf("cons_quantity")];
							if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) $issValue += $row[csf("cons_amount")];
							  
					/*		//total sum END-----------------------
						$each_pro_id[$row[csf("prod_id")]]=$row[csf("prod_id")];
						$m++;
						}
						$total_balQnty=0;
						$total_balValue=0;*/

							
						} ?> <!---- END FOREACH LOOP-----> 
					
                     
					<tr class="tbl_bottom">
						<td colspan="6" align="right">Total</td>
						<td align="right" ><? echo number_format($rcvQnty,2); ?></td><td></td><td align="right" ><? echo number_format($rcvValue,2); ?></td>
						<td align="right" ><? echo number_format($issQnty,2); ?></td><td></td><td align="right" ><? echo number_format($issValue,2); ?></td>                                    
						<td>&nbsp;</td><td></td><td>&nbsp;</td>
					</tr>  
			</table> 
		 </div>  
       </div>    
		<?	 
		
	}
	
	if($cbo_method==1 || $cbo_method==2) //FIFO=1 //LIFO=2 ################################################################################ 
	{
		 
		$sql = "select a.id,a.prod_id,a.transaction_date,a.transaction_type,a.cons_quantity,a.cons_rate,a.cons_amount, b.product_name_details,b.unit_of_measure,b.lot,c.knit_dye_source,c.knit_dye_company,c.issue_purpose
				from inv_transaction a left join inv_issue_master c on a.mst_id=c.id and a.transaction_type in (2,3), product_details_master b 
				where a.prod_id in ($txt_product_id) and a.prod_id=b.id and a.item_category=1 $search_cond order by a.transaction_date, a.prod_id ASC";
		//echo $sql;die;
		$result = sql_select($sql);	
		
		$checkItemArr=array();
		$balQnty=$balValue=0; 
		$rcvQnty=$rcvValue=$issQnty=$issValue=0;
		$balMRRArray=$qntyMRRArray=$amtMRRArray=array();
		$deductQntyArr=$deductAmtArr=array();
		$i=1;
		ob_start();	
		?>
		<div> 	
            <table class="rpt_table" border="1" cellpadding="2" cellspacing="0" style="width:1600px" id="table_header_1" > 
				<thead>
                	<tr class="form_caption" style="border:none;">
                        <td colspan="17" align="center" style="border:none;font-size:16px; font-weight:bold" >Yarn Item Ledger </td> 
                    </tr>
                    <tr style="border:none;">
                            <td colspan="17" align="center" style="border:none; font-size:14px;">
                                Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                            </td>
                    </tr>
                    <tr style="border:none;">
                            <td colspan="17" align="center" style="border:none;font-size:12px; font-weight:bold">
                                <? if($from_date!="" || $to_date!="")echo "From ".change_date_format($from_date)." To ".change_date_format($to_date)."" ;?>
                            </td>
                    </tr>
                    <tr>
                        <td colspan="13">&nbsp;</td>
                        <td colspan="4" align="center"><b><? if($cbo_method==1){ echo "FIFO Method"; }else { echo "LIFO Method"; }?></b></td>
                    </tr>
                 
                    <tr>
                        <th width="50" rowspan="2">SL</th>
                        <th width="80" rowspan="2">Trans Date</th>
                        <th width="130" rowspan="2">Trans Ref No</th>
                        <th width="80" rowspan="2">Trans Type</th>
                        <th width="80" rowspan="2">Purpose</th>
                        <th width="100" rowspan="2">Trans With</th>
                        <th width="" colspan="3">Receive</th>
                        <th width="" colspan="4">Issue</th>
                        <th width="" colspan="4">Balance</th>                    
                    </tr>
                    <tr>
                      <th width="100">Qnty</th>
                      <th width="70">Rate</th>
                      <th width="110">Value</th>
                      <th width="120">Used MRR</th>
                      <th width="100">Qnty</th>
                      <th width="70">Rate</th>
                      <th width="110">Value</th>
                      <th width="120">Bal MRR</th>
                      <th width="100">Qnty</th>
                      <th width="70">Rate</th>
                      <th width="110">Value</th>
                  </tr>
                </thead> 
         </table> 
         <div style="width:1620px; overflow-y:scroll; max-height:250px" id="scroll_body">
               <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" style="width:1600px" id="table_body" >       
                	<?
						
						//opening balance query-----------
						$trResult=$openingQnty=$openingRate=$openingBal=array();
						if( $from_date!="" && $to_date!="" ) 
						{
							//for opening balance
							if($db_type==2) $from_date=date("j-M-Y",strtotime($from_date)); 
							if($db_type==0) $from_date=change_date_format($from_date, 'yyyy-mm-dd'); 
							$sqlTR ="select a.id,a.transaction_type,a.cons_quantity,a.cons_amount,b.recv_trans_id, b.issue_qnty, b.amount
									from inv_transaction a left join inv_mrr_wise_issue_details b on b.issue_trans_id=a.id and b.entry_form in (3,8)
									where a.prod_id in ($txt_product_id) and a.transaction_date < '".$from_date."' and a.status_active=1 and a.is_deleted=0
									";
							$trResult = sql_select($sqlTR); 
							foreach($trResult as $key)
							{
								if($key[csf("transaction_type")]==1 ||$key[csf("transaction_type")]==4)
								{  
									$openingQnty[$receiveMRR[$key[csf("id")].$key[csf("transaction_type")]]] += $key[csf("cons_quantity")];
									$openingBal[$receiveMRR[$key[csf("id")].$key[csf("transaction_type")]]] += $key[csf("cons_amount")];
								}
								else if($key[csf("transaction_type")]==2 ||$key[csf("transaction_type")]==3)
								{ 
									$openingQnty[$trWiseReceiveMRR[$key[csf("recv_trans_id")]]] -= $key[csf("issue_qnty")];
									$openingBal[$trWiseReceiveMRR[$key[csf("recv_trans_id")]]] -= $key[csf("amount")];
								}
							}
							
						}
						 
						$flag=0; 
						$openingMRR="";
						$opening_qnty="";
						$opening_rate="";
						$opening_balance="";  
						?> 
						 <tr style="background-color:#FFFFCC">
							<td colspan="13" align="right"><b>Opening Balance</b></td>  
							<?
								foreach($openingQnty as $key=>$val)
								{
									$openingMRR .= $key."<br>";  
									$opening_qnty .= $val."<br>";  
									$opening_rate .= number_format($openingBal[$key]/$val,2)."<br>";
									$opening_balance .= $openingBal[$key]."<br>"; 
									$flag=1;
								}
								
							?>
							<td style="font-size:9px">	 <? echo $openingMRR; ?></td>
							<td width="80" align="right"><? echo $opening_qnty; ?></td>
							<td width="60" align="right"><? echo $opening_rate; ?></td>
							<td width="" align="right">  <? echo $opening_balance; ?></td>              
						</tr> 
						<? 
						
						// end opening balance foreach-------- 
					?>	
                    
                    
                    
					<?
							foreach($result as $row)
							{
								//check items new or not and print product description
								if(!in_array($row[csf("prod_id")],$checkItemArr))
								{
									if($i!=1) // product wise sum/total here------------
									{
										?>                                
										<tr class="tbl_bottom">
											<td colspan="6" align="right">Total</td>
											<td><? echo number_format($rcvQnty,2); ?></td><td>&nbsp;</td><td><? echo number_format($rcvValue,2); ?></td>
											<td>&nbsp;</td><td><? echo number_format($issQnty,2); ?></td><td>&nbsp;</td><td><? echo number_format($issValue,2); ?></td>							
 											<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td> <td>&nbsp;</td>
 										</tr>  
										
                                        <!-- product wise herder -->
										<thead>
											<tr>
												<td colspan="13"><b>Product ID : <? echo $row[csf("prod_id")]." , ".$row[csf("product_name_details")].", Lot#".$row[csf("lot")].", UOM#".$unit_of_measurement[$row[csf("unit_of_measure")]]; ?></b></td>
												<td colspan="4" align="center">&nbsp;</td>
											</tr>
										</thead>
										<!-- product wise herder END -->
										<?										
									}
										
									$checkItemArr[$row[csf("prod_id")]]=$row[csf("prod_id")];
									$rcvQnty=$rcvValue=$issQnty=$issValue=0; // initialize variable
									$balMRR="";
									$rcvQnty=$rcvValue=$issQnty=$issValue=0;
									$balMRRArray=$qntyMRRArray=$amtMRRArray=$rateMRRArray=array();
								}							
								
								//print product name details report header---------------------------
								if($i==1)
								{
								?>  
                             		<thead>
                                        <tr>
                                            <td colspan="13"><b>Product ID : <? echo $row[csf("prod_id")]." , ".$row[csf("product_name_details")].", Lot#".$row[csf("lot")].", UOM#".$unit_of_measurement[$row[csf("unit_of_measure")]]; ?></b></td>
                                            <td colspan="4" align="center">&nbsp;</td>
                                        </tr>
                                    </thead>
								<?
								}
								//print product name details header END -------------------------	
								
								if ($i%2==0)$bgcolor="#E9F3FF";	else $bgcolor="#FFFFFF"; 
								if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) 
									$stylecolor='style="color:#A61000"';
								else
									$stylecolor='style="color:#000000"';
								
								?>
								
								
								<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									<td width="50"><? echo $i; ?></td>								
									<td width="80"><? echo $row[csf("transaction_date")]; ?></td>                                 
									<td width="130"><p><? echo $mrrArray[$row[csf("id")].$row[csf("transaction_type")]]; ?></p></td>
									<td width="90"><p><? echo $transaction_type[$row[csf("transaction_type")]]; ?></p></td>
									<td width="80"><p><? echo $issuePupose[$row[csf("id")]]; ?></p></td>
									<? 										
										if($row[csf("knit_dye_source")]==1)
                                            $transactionWith =  $companyArr[$row[csf("knit_dye_company")]]; 
                                        else  	
                                            $transactionWith =  $supplierArr[$row[csf("knit_dye_company")]];
 									?>
                                    
                                    <td width="100"><p><? echo $transactionWith; ?></p></td>
									<td width="100" align="right"><p><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_quantity")],2); ?></p></td>
									<td width="70" align="right"><p><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_rate")],2); ?></p></td>
									<td width="110" align="right"><p><? if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) echo number_format($row[csf("cons_amount")],2); ?></p></td>              
									<?
									$sqlMRRWise = sql_select("select id,recv_trans_id,issue_trans_id,issue_qnty,rate,amount,prod_id,entry_form from inv_mrr_wise_issue_details where issue_trans_id=".$row[csf('id')]." and entry_form in (3,8)");  
									//echo "select id,recv_trans_id,issue_trans_id,issue_qnty,rate,amount,prod_id,entry_form from inv_mrr_wise_issue_details where issue_trans_id=".$row[csf('id')]." and entry_form in (3,8)";
									$usedMRR = $mrrQnty = $mrrRate = $mrrValue = "";
									foreach($sqlMRRWise as $res)
									{
										if($usedMRR=="")  $usedMRR 	= $trWiseReceiveMRR[$res[csf("recv_trans_id")]]; 	else $usedMRR 	.= "<br>".$trWiseReceiveMRR[$res[csf("recv_trans_id")]];
										if($mrrQnty=="")  $mrrQnty 	= $res[csf("issue_qnty")]; 			 				else $mrrQnty 	.= "<br>".number_format($res[csf("issue_qnty")],2);
										if($mrrRate=="")  $mrrRate 	= $res[csf("rate")]; 			 					else $mrrRate 	.= "<br>".number_format($res[csf("rate")],2);
										if($mrrValue=="") $mrrValue = $res[csf("amount")]; 			 					else $mrrValue 	.= "<br>".number_format($res[csf("amount")],2);
										
										$deductAmtArr[$trWiseReceiveMRR[$res[csf("recv_trans_id")]]]=$res[csf("amount")];
										$deductQntyArr[$trWiseReceiveMRR[$res[csf("recv_trans_id")]]]=$res[csf("issue_qnty")];
 									
									} 
									?>
                                    
                                    <td width="120" align="left" ><p><? echo $usedMRR; ?></p></td>
                                    <td width="100" align="right"><p><? echo $mrrQnty; ?></p></td>                                    
                                    <td width="70" align="right"><p><? echo $mrrRate; ?></p></td>
                                    <td width="110" align="right"><p><? echo $mrrValue;?></p></td>

									<?																		
																				
										if($flag==1)
										{
											foreach($openingQnty as $key=>$val)
											{
												$balMRRArray[$key] = $key; 
												$qntyMRRArray[$key] = $val; 
												$amtMRRArray[$key] = $openingBal[$key];												
											}
											$flag=0;
										}
										
										//receive-------------
										if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4)
										{ 
											$balMRRArray[$mrrArray[$row[csf("id")].$row[csf("transaction_type")]]]  =$mrrArray[$row[csf("id")].$row[csf("transaction_type")]];
											$qntyMRRArray[$mrrArray[$row[csf("id")].$row[csf("transaction_type")]]] =$row[csf("cons_quantity")];
											$amtMRRArray[$mrrArray[$row[csf("id")].$row[csf("transaction_type")]]]  =$row[csf("cons_amount")];
										}
										 
										//issue---------------
										$intersectArr=array(); // for eliminate from array 
										if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3)
										{
											foreach($qntyMRRArray as $key=>$val){
												
												if(!array_key_exists($key,$deductQntyArr))$deductQntyArr[$key]=0;
												if(!array_key_exists($key,$deductAmtArr))$deductAmtArr[$key]=0;
												
												$balance = $val - $deductQntyArr[$key]; //receive qnty - issue qnty 
												if($balance==0)
												{ 
													$intersectArr[$key]=$key;
												}
												else
												{
													$qntyMRRArray[$key] = $qntyMRRArray[$key]-$deductQntyArr[$key];
													$amtMRRArray[$key]  = $amtMRRArray[$key]-$deductAmtArr[$key]; 
													//after deduction set value o
													$deductQntyArr[$key]=0; 
													$deductAmtArr[$key]=0;
												}
											}
										}
										 
										
									 	$balMRRArray  = array_diff_key($balMRRArray,$intersectArr); // for MRR No
										$qntyMRRArray = array_diff_key($qntyMRRArray,$intersectArr); // for MRR WISE QNTY
										$amtMRRArray  = array_diff_key($amtMRRArray,$intersectArr); // for MRR WISE VALUE
										 
										
										//calculate for MRR WISE RATE
										$rateMRRArray=array();
										foreach($qntyMRRArray as $key=>$aVal)
										{
											$rateMRRArray[$key]= number_format($amtMRRArray[$key]/$aVal,2);
										}
									?> 
									<td width="120" align="left"><p><? foreach($balMRRArray as $arrval){ echo $arrval."<br />"; } ?></p></td>
									<td width="100" align="right"><p><? foreach($qntyMRRArray as $arrval){ echo number_format($arrval,2)."<br />"; } ?></p></td>
									<td width="70" align="right"><p><? foreach($rateMRRArray as $arrval){ echo number_format($arrval,2)."<br />"; } ?></p></td>
									<td width="110" align="right"><p><? foreach($amtMRRArray as $arrval){ echo number_format($arrval,2)."<br />"; } ?></p></td>              
								</tr>
						
						<? 												
							$i++;
							
							//total sum START-----------------------
							if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) $rcvQnty += $row[csf("cons_quantity")];
							if($row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==4) $rcvValue += $row[csf("cons_amount")];
							
							if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) $issQnty += $row[csf("cons_quantity")];
							if($row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3) $issValue += $row[csf("cons_amount")];  
							//total sum END-----------------------
							
						} ?> <!---- END FOREACH LOOP-----> 
					 
					 
					<tr class="tbl_bottom">
						<td colspan="6" align="right">Total</td>
						<td align="right"><? echo number_format($rcvQnty,2); ?></td><td>&nbsp;</td><td align="right"><? echo number_format($rcvValue,2); ?></td>
						<td>&nbsp;</td><td align="right"><? echo number_format($issQnty,2); ?></td><td>&nbsp;</td><td align="right"><? echo number_format($issValue,2); ?></td>  
 						<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
 					</tr> 
			</table> 
      </div>  
    </div>    
	<?	 
		
		/*$html = ob_get_contents();
		ob_clean();
		$new_link=create_delete_report_file( $html, 2, $delete, "../../../" );
		
 		echo "$html";
		exit();*/
		
	}
	
	$html = ob_get_contents();
		ob_clean();
		//$new_link=create_delete_report_file( $html, 2, $delete, "../../../" );
		foreach (glob("*.xls") as $filename) {
		//if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
		}
		//---------end------------//
		$name=time();
		$filename=$user_id."_".$name.".xls";
		$create_new_doc = fopen($filename, 'w');	
		$is_created = fwrite($create_new_doc, $html);
		echo "$html**$filename"; 
		exit();
	 
}

?>

