<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


if ($action=="check_defarent_currency")
{
	//$nameArray=sql_select( "select id,machine_no from lib_machine_name where machine_no=$data" ); 
	//if(!$nameArray){echo "1";}  //WHERE tutorial_author LIKE '%jay';
}


if($action=="cutting_print") 
{
	extract($_REQUEST);
	//echo load_html_head_contents("Sub-Contract Delivery Challan", "../", 1,1, $unicode,1,'');
	$data=explode('*',$data);
	ob_start();
	?>
	<script>
	
	</script>
	<!--</head>
	<body>-->
        <div id="table_row" style="width:930px;">
		<?
        $company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
        $location=return_field_value("location_name","lib_location","company_id=$data[1]");
        $address=return_field_value("address","lib_location","company_id=$data[1]");
        $party_library=return_library_array( "select id,buyer_name from lib_buyer", "id","buyer_name"  );
        $party_address=return_field_value("address_1","lib_buyer","id=$data[2]");
        ?>
        <table width="930">
            <tr class="form_caption">
                <td colspan="4" align="center"><h1><? echo $company_library[$data[1]]; ?></h1></td>
            </tr>
            <tr class="form_caption">
                <td colspan="4" align="center"><? echo $location.",".$address; ?></td>
            </tr>
            <tr>
                <td colspan="4" align="center"><center><strong><u><h2>Cutting Bill</h2></u></strong></center></td>
            </tr>
                <br><br>
            <tr>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td><strong>Bill No : </strong> &nbsp; &nbsp; &nbsp; &nbsp; <? echo $data[0]; ?></td> <td width="230px" align="left"></td>
                <td align="right"><strong>Bill Date: </strong></td><td width="230px"> <? echo $data[4]; ?></td>
            </tr>
            <tr>
                <td><strong>Party Name: </strong> <? echo $party_library[$data[2]]; ?></td> <td width="230px"> </td>
                <td align="right"><strong>Address : </strong> </td>  <td width="230px"><? echo $party_address; ?></td>
            </tr>
        </table>
        <br>
        <div style="width:100%;">
        <table cellspacing="0" width="910"  border="1" rules="all" class="" >
            <thead bgcolor="#dddddd" align="center">
                <th width="30">SL</th>
                <th width="70" align="center">Challan No</th>
                <th width="90"  align="center">Delv Date</th>
                <th width="70"align="center">Order No</th> 
                <th width="60"  align="center">Cust Buyer</th>
                <th width="60"  align="center">Cust Style</th>
                <!--<th width="110"  align="center">Yarn Desc</th>   -->                
                <th width="120"  align="center">Garments Item</th>
                <th width="50"  align="center">No of Roll</th>
                <th width="50"  align="center">Delv Qnty</th>
                <th width="30"  align="center">UOM</th>
                <th width="30"  align="center">Rate</th>
                <th width="40"  align="center">Amount</th>
                <th width="80"  align="center">Remarks</th>
            </thead>
			<?
				$i=1;
				$sql_result =sql_select("select a.id,a.chalan_no,a.process_id,a.item_id,a.delivery_date,a.delivery_qnty,a.packing_qnty,a.remarks,b.order_no,b.cust_buyer,b.cust_style_ref,b.order_uom,b.rate,(a.delivery_qnty*b.rate) as amount,c.currency_id from subcon_delivery a,subcon_ord_dtls b,subcon_ord_mst c where a.order_id=b.id and b.job_no_mst=c.subcon_job and a.id in ( $data[3] ) and a.party_id='$data[2]' and a.process_id='1' and a.status_active=1"); 
				foreach($sql_result as $row)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
					?>
					<tr id="tr_<?  echo $row[csf('id')]; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; border:1px solid #000" > 
                        <td ><? echo $i; ?></td>
                        <td><? echo $row[csf('chalan_no')]; ?></td>
                        <td><? echo change_date_format($row[csf('delivery_date')]); ?></td>
                        <td ><? echo $row[csf('order_no')]; ?></td>
                        <td><? echo $row[csf('cust_buyer')]; ?></td>
                        <td><? echo $row[csf('cust_style_ref')]; ?></td>
                        <!--<td><?// echo $yarn_desc_arr[$row[csf('item_id')]]; ?></td>-->
                        <td ><? echo $garments_item[$row[csf('item_id')]]; ?></td>
                        <td ><? echo $row[csf('packing_qnty')]; ?></td>
                        <td align="right"><? echo $row[csf('delivery_qnty')]; ?></td>
                        <td ><? echo $unit_of_measurement[$uom=$row[csf('order_uom')]]; ?></td>
                        <td align="right"><? echo number_format($row[csf('rate')],2,'.',''); ?></td>
                        <td align="right"><? echo number_format($row[csf('amount')],2,'.','');  $total_amount += $row['amount']; ?></td>
                        <td ><? echo $row[csf('remarks')]; ?></td>
                        <? 
							$carrency_id=$row['currency_id'];
							if($carrency_id==1){$paysa_sent="Paisa";} else if($carrency_id==2){$paysa_sent="CENTS";}
                        ?>
					</tr>
					<?php
					$i++;
				}
			?>
			<tr> 
                <td align="right" colspan="8" >Total</td>
					<? $total_delivery_qnty=return_field_value("sum(delivery_qnty)","subcon_delivery","id in ($data[3]) and status_active=1 and is_deleted=0"); ?>
                <td align="right" style="font-weight:bold"><? echo $total_delivery_qnty; ?></td>
                <td></td>
                <td width="30" align="center" style="border:1px solid #000">Total</td>
                <td width="40" align="right" style="border:1px solid #000; font-weight:bold;"><? echo $format_total_amount=number_format($total_amount, 2, '.', '') ?></td>
                <td width="80" align="center" style="border:1px solid #000"></td>
			</tr>
			<tr>
                <td colspan="14" align="left" style="border:1px solid #000"><b>In Word: <? echo number_to_words($format_total_amount,$currency[$carrency_id],$paysa_sent); ?></b></td>
			</tr>
			</table>
            <br><br>
            <table width="930" align="left" > 
                <tr>
                    <td colspan=12 align=left>&bull; Receiver should be aware of the quantity 
                    &amp; specification of the Product(s) at the time of taking delivery.</td></tr>
                <tr>
                    <td colspan=12 align=left>&bull; No claim will be entertained after delivery of goods</td></tr>
                <tr>
                    <td colspan=12 align=left>&bull; Delivery Challan have been attached.</td></tr>
                <tr>
                    <td colspan=12 align=left>&bull; Payment should be made within seven days from 
                    the bill date.</td></tr> 
                <tr>
                    <td colspan="12" height="10">&nbsp;</td>
                </tr>
            </table>
            <br><br>
            <table width="930">
                <tr>
                    <td width=50>___________</td>
                    <td width=50></td>
                    <td width=1></td>
                    <td width=50>___________</td>
                    <td width=78></td>
                    <td width=1></td>
                    <td width=50>__________</td>
                    <td width=50></td>
                    <td width=1></td>
                    <td width=50>___________</td>
                    <td width=50></td>
                </tr>
                <tr>
                    <td colspan=3 ><b>Received By</b></td>
                    <td colspan=3 ><b>Prepared By</b></td>
                    <td colspan=3 ><b>Checked By</b></td>
                    <td colspan=3 ><b>Authorized By</b></td>
                </tr>
            </table>
        </div>
	</div>
	<?
	$html = ob_get_contents();
	ob_clean();
	echo "$html";
	exit();
}
?>