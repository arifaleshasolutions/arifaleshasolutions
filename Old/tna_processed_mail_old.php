<?php

	date_default_timezone_set("Asia/Dhaka");
	
	require_once('includes/common.php');

	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
	$supplier_library = return_library_array("select id,supplier_name from lib_supplier where status_active=1 and is_deleted=0","id","supplier_name");
	$dealing_marchant = return_library_array("select id,team_member_name from lib_mkt_team_member_info where status_active=1 and is_deleted=0","id","team_member_name");
	$task_short_name = return_library_array("select id,task_short_name from lib_tna_task where status_active=1 and is_deleted=0","id","task_short_name");
	$po_number = return_library_array("select id,po_number from wo_po_break_down where status_active=1 and is_deleted=0","id","po_number");
	
	
	$current_date=add_date(date("Y-m-d"),0);
	$tomorrow=add_date(date("Y-m-d"),1);
	$day_after_tomorrow=add_date(date("Y-m-d"),2);
	
	$prev_date=add_date(date("Y-m-d"),-1);
	
	ob_start();
?>
<table width="1020">
    <tr>
    	<td height="30" valign="top" align="left">Dear Sir,</td>
    </tr>
    <tr>
    	<td valign="top" align="left"></td>
    </tr>
    <tr>
    	<td height="40" valign="top" align="left">Task Reminder Mail</td>
    </tr>

    <tr>
    	<td valign="top" align="left">
    		<table width="100%" cellpadding="0" cellspacing="0" border="1">
                <tr>
                    <td colspan="10" height="40" align="center"><strong>Task Starting Reminder</strong></td>
                </tr>
				<?
                	$sql_mst="select b.dealing_marchant from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_start_date between '".$current_date."' and '".$day_after_tomorrow."' and a.actual_start_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.dealing_marchant";
					$nameArray_mst=sql_select($sql_mst);
					$tot_rows1=count($nameArray_mst);
					foreach($nameArray_mst as $row)
					{
						$j++;
                ?>
                <tr><td height="30" valign="top" colspan="10">&nbsp;</td></tr>
				<tr><td colspan="2"><strong>Dealing Merchant :</strong></td><td colspan="8">&nbsp;&nbsp;&nbsp;<strong><? echo $dealing_marchant[$row[csf('dealing_marchant')]]; ?></strong></td></tr>
                <tr>
                    <td width="30" align="center"><strong>SL</strong></td>
                    <td width="130" align="center"><strong>Task Name</strong></td>
                    <td width="110" align="center"><strong>Buyer</strong></td>
                    <td width="90" align="center"><strong>Job No</strong></td>
                    <td width="100" align="center"><strong>Style Ref.</strong></td>
                    <td width="100" align="center"><strong>Order</strong></td>
                    <td width="75" align="center"><strong>Ship Date</strong></td>
                    <td width="75" align="center"><strong><? echo change_date_format($current_date); ?></strong></td>
                    <td width="75" align="center"><strong><? echo change_date_format($tomorrow); ?></strong></td>
                    <td width="75" align="center"><strong><? echo change_date_format($day_after_tomorrow); ?></strong></td>
                </tr>
				<?
                	$i=0;
					
                	$sql_dtls="select a.id,a.task_number,b.buyer_name,a.job_no,a.po_number_id,a.shipment_date,a.task_start_date,b.style_ref_no from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_start_date between '".$current_date."' and '".$day_after_tomorrow."' and a.actual_start_date='0000-00-00' and b.dealing_marchant='".$row[csf('dealing_marchant')]."' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.task_start_date";
					$nameArray_dtls=sql_select($sql_dtls);
					foreach($nameArray_dtls as $row_dtls)
					{
					$i++;
                ?>
                <tr>
                    <td align="center"><? echo $i; ?></td>
                    <td><? echo $task_short_name[$row_dtls[csf('task_number')]]; ?></td>
                    <td><? echo $buyer_library[$row_dtls[csf('buyer_name')]]; ?></td>
                    <td><? echo $row_dtls[csf('job_no')]; ?></td>
                    <td><? echo $row_dtls[csf('style_ref_no')]; ?></td>
                    <td><? echo $po_number[$row_dtls[csf('po_number_id')]]; ?></td> 
                    <td align="center"><?  echo change_date_format($row_dtls[csf('shipment_date')]); ?></td>
                    <td align="center">
						<?
							if($current_date==$row_dtls[csf('task_start_date')])  
							echo change_date_format($row_dtls[csf('task_start_date')]); 
                        ?>
                    </td>
                    <td align="center">
						<?
							if($tomorrow==$row_dtls[csf('task_start_date')])  
							echo change_date_format($row_dtls[csf('task_start_date')]); 
                        ?>
                    </td>
                    <td align="center">
						<?
							if($day_after_tomorrow==$row_dtls[csf('task_start_date')])  
							echo change_date_format($row_dtls[csf('task_start_date')]); 
                        ?>
                    </td>
                </tr>
				<?
					}
					}
					if($tot_rows1==0)
					{
					?>
						<tr><td colspan="10" align="center"><font size="+1"; color="#FF0000"><strong>NO ENTRY FOUND</strong></font></td></tr>
					<?	
					}
                ?>
			</table>
		</td>
	</tr>
</table>
<?
	/*$to="";
	$sql = "SELECT c.email_address FROM mail_group_mst a, mail_group_child b, user_mail_address c where b.mail_group_mst_id=a.id and a.mail_item=3 and b.mail_user_setup_id=c.id and a.company_id=$compid";
	$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
	while( $row = mysql_fetch_assoc( $result ) ) 
	{
		if ($to=="")  $to=$row['email_address']; else $to=$to.", ".$row['email_address']; 
	}
	$subject="Total Activities of ( Date :".date("d-m-Y", $a).")";
	//$subject="Yesterday  total activities";
	$message="";
	$message=ob_get_contents();
	ob_clean();
	$header=mail_header();
	
	if (mail($to,$subject,$message,$header))
		echo "****Mail Sent.---".date("Y-m-d");
	else
		echo "****Mail Not Sent.---".date("Y-m-d");
		die;*/
		ob_start();
?> 

<table width="1020">
    <tr>
    	<td height="30" valign="top" align="left">Dear Sir,</td>
    </tr>
    <tr>
    	<td valign="top" align="left"></td>
    </tr>
    <tr>
    	<td height="40" valign="top" align="left">Task Reminder Mail</td>
    </tr>
    <tr>
    	<td valign="top" align="left">
    		<table width="100%" cellpadding="0" cellspacing="0" border="1">
                <tr>
                    <td colspan="10" height="40" align="center"><strong>Task Complition Reminder</strong></td>
                </tr>
				<?
                	$sql_mst="select b.dealing_marchant from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_finish_date between '".$current_date."' and '".$day_after_tomorrow."' and a.actual_finish_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.dealing_marchant";
					$nameArray_mst=sql_select($sql_mst);
					$tot_rows1=count($nameArray_mst);
					foreach($nameArray_mst as $row)
					{
						$j++;
                ?>
                <tr><td height="30" valign="top" colspan="10">&nbsp;</td></tr>
				<tr><td colspan="2"><strong>Dealing Merchant :</strong></td><td colspan="8">&nbsp;&nbsp;&nbsp;<strong><? echo $dealing_marchant[$row[csf('dealing_marchant')]]; ?></strong></td></tr>
                <tr>
                    <td width="30" align="center"><strong>SL</strong></td>
                    <td width="130" align="center"><strong>Task Name</strong></td>
                    <td width="110" align="center"><strong>Buyer</strong></td>
                    <td width="90" align="center"><strong>Job No</strong></td>
                    <td width="100" align="center"><strong>Style Ref.</strong></td>
                    <td width="100" align="center"><strong>Order</strong></td>
                    <td width="75" align="center"><strong>Ship Date</strong></td>
                    <td width="75" align="center"><strong><? echo change_date_format($current_date); ?></strong></td>
                    <td width="75" align="center"><strong><? echo change_date_format($tomorrow); ?></strong></td>
                    <td width="75" align="center"><strong><? echo change_date_format($day_after_tomorrow); ?></strong></td>
                </tr>
				<?
                	$i=0;
                	$sql_dtls="select a.id,a.task_number,b.buyer_name,a.job_no,a.po_number_id,a.shipment_date,a.task_finish_date,b.style_ref_no from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_finish_date between '".$current_date."' and '".$day_after_tomorrow."' and b.dealing_marchant='".$row[csf('dealing_marchant')]."' and a.actual_finish_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.task_finish_date";
					$nameArray_dtls=sql_select($sql_dtls);
					foreach($nameArray_dtls as $row_dtls)
					{
					$i++;
                ?>
                <tr>
                    <td align="center"><? echo $i; ?></td>
                    <td><? echo $task_short_name[$row_dtls[csf('task_number')]]; ?></td>
                    <td><? echo $buyer_library[$row_dtls[csf('buyer_name')]]; ?></td>
                    <td><? echo $row_dtls[csf('job_no')]; ?></td>
                    <td><? echo $row_dtls[csf('style_ref_no')]; ?></td>
                    <td><? echo $po_number[$row_dtls[csf('po_number_id')]]; ?></td> 
                    <td align="center"><?  echo change_date_format($row_dtls[csf('shipment_date')]); ?></td>
                    <td align="center">
						<?
							if($current_date==$row_dtls[csf('task_finish_date')])  
							echo change_date_format($row_dtls[csf('task_finish_date')]); 
                        ?>
                    </td>
                    <td align="center">
						<?
							if($tomorrow==$row_dtls[csf('task_finish_date')])  
							echo change_date_format($row_dtls[csf('task_finish_date')]); 
                        ?>
                    </td>
                    <td align="center">
						<?
							if($day_after_tomorrow==$row_dtls[csf('task_finish_date')])  
							echo change_date_format($row_dtls[csf('task_finish_date')]); 
                        ?>
                    </td>
                </tr>
				<?
					}
					}
					if($tot_rows1==0)
					{
					?>
						<tr><td colspan="10" align="center"><font size="+1"; color="#FF0000"><strong>NO ENTRY FOUND</strong></font></td></tr>
					<?	
					}
                ?>
			</table>
		</td>
	</tr>
</table>
<?
	/*$to="";
	$sql = "SELECT c.email_address FROM mail_group_mst a, mail_group_child b, user_mail_address c where b.mail_group_mst_id=a.id and a.mail_item=2 and b.mail_user_setup_id=c.id and a.company_id=$compid";
	$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
	while( $row = mysql_fetch_assoc( $result ) ) 
	{
		if ($to=="")  $to=$row['email_address']; else $to=$to.", ".$row['email_address']; 
	}
	$subject="Total Activities of ( Date :".date("d-m-Y", $a).")";
	//$subject="Yesterday  total activities";
	$message="";
	$message=ob_get_contents();
	ob_clean();
	$header=mail_header();
	
	if (mail($to,$subject,$message,$header))
		echo "****Mail Sent.---".date("Y-m-d");
	else
		echo "****Mail Not Sent.---".date("Y-m-d");
		die;*/
		ob_start();
?> 

<table width="1020">
    <tr>
    	<td height="30" valign="top" align="left">Dear Sir,</td>
    </tr>
    <tr>
    	<td valign="top" align="left"></td>
    </tr>
    <tr>
    	<td height="40" valign="top" align="left">Task Pending Mail</td>
    </tr>
    <tr>
    	<td valign="top" align="left">
    		<table width="100%" cellpadding="0" cellspacing="0" border="1">
                <tr>
                    <td colspan="7" height="40" align="center"><strong>Task Start Pending Of &nbsp;(&nbsp;Date :&nbsp;<? echo change_date_format($prev_date); ?>&nbsp;)</strong></td>
                </tr>
				<?
                	$sql_mst="select b.dealing_marchant from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_start_date='".$prev_date."' and a.actual_start_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.dealing_marchant";
					$nameArray_mst=sql_select($sql_mst);
					$tot_rows1=count($nameArray_mst);
					foreach($nameArray_mst as $row)
					{
						$j++;
                ?>
                <tr><td height="30" valign="top" colspan="7">&nbsp;</td></tr>
				<tr><td colspan="2"><strong>Dealing Merchant :</strong></td><td colspan="5">&nbsp;&nbsp;&nbsp;<strong><? echo $dealing_marchant[$row[csf('dealing_marchant')]]; ?></strong></td></tr>
                <tr>
                    <td width="30" align="center"><strong>SL</strong></td>
                    <td width="200" align="center"><strong>Task Name</strong></td>
                    <td width="200" align="center"><strong>Buyer</strong></td>
                    <td width="100" align="center"><strong>Job No</strong></td>
                    <td width="100" align="center"><strong>Style Ref.</strong></td>
                    <td width="155" align="center"><strong>Order</strong></td>
                    <td width="75" align="center"><strong>Ship Date</strong></td>
                </tr>
				<?
                	$i=0;
                	$sql_dtls="select a.id,a.task_number,b.buyer_name,a.job_no,a.po_number_id,a.shipment_date,b.style_ref_no from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_start_date='".$prev_date."' and b.dealing_marchant='".$row[csf('dealing_marchant')]."' and a.actual_start_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.task_start_date";
					$nameArray_dtls=sql_select($sql_dtls);
					foreach($nameArray_dtls as $row_dtls)
					{
					$i++;
                ?>
                <tr>
                    <td align="center"><? echo $i; ?></td>
                    <td><? echo $task_short_name[$row_dtls[csf('task_number')]]; ?></td>
                    <td><? echo $buyer_library[$row_dtls[csf('buyer_name')]]; ?></td>
                    <td><? echo $row_dtls[csf('job_no')]; ?></td>
                    <td><? echo $row_dtls[csf('style_ref_no')]; ?></td>
                    <td><? echo $po_number[$row_dtls[csf('po_number_id')]]; ?></td> 
                    <td align="center"><?  echo change_date_format($row_dtls[csf('shipment_date')]); ?></td>
                </tr>
				<?
					}
					}
					if($tot_rows1==0)
					{
					?>
						<tr><td colspan="7" align="center"><font size="+1"; color="#FF0000"><strong>NO ENTRY FOUND</strong></font></td></tr>
					<?	
					}
                ?>
			</table>
		</td>
	</tr>
</table>
<?
	/*$to="";
	$sql = "SELECT c.email_address FROM mail_group_mst a, mail_group_child b, user_mail_address c where b.mail_group_mst_id=a.id and a.mail_item=2 and b.mail_user_setup_id=c.id and a.company_id=$compid";
	$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
	while( $row = mysql_fetch_assoc( $result ) ) 
	{
		if ($to=="")  $to=$row['email_address']; else $to=$to.", ".$row['email_address']; 
	}
	$subject="Total Activities of ( Date :".date("d-m-Y", $a).")";
	//$subject="Yesterday  total activities";
	$message="";
	$message=ob_get_contents();
	ob_clean();
	$header=mail_header();
	
	if (mail($to,$subject,$message,$header))
		echo "****Mail Sent.---".date("Y-m-d");
	else
		echo "****Mail Not Sent.---".date("Y-m-d");
		die;*/
		ob_start();
?> 

<table width="1020">
    <tr>
    	<td height="30" valign="top" align="left">Dear Sir,</td>
    </tr>
    <tr>
    	<td valign="top" align="left"></td>
    </tr>
    <tr>
    	<td height="40" valign="top" align="left">Task Pending Mail</td>
    </tr>
    <tr>
    	<td valign="top" align="left">
    		<table width="100%" cellpadding="0" cellspacing="0" border="1">
                <tr>
                    <td colspan="7" height="40" align="center"><strong>Task Completion Pending Of &nbsp;(&nbsp;Date :&nbsp;<? echo change_date_format($prev_date); ?>&nbsp;)</strong></td>
                </tr>
				<?
                	$sql_mst="select b.dealing_marchant from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_finish_date='".$prev_date."' and a.actual_finish_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.dealing_marchant";
					$nameArray_mst=sql_select($sql_mst);
					$tot_rows1=count($nameArray_mst);
					foreach($nameArray_mst as $row)
					{
						$j++;
                ?>
                <tr><td height="30" valign="top" colspan="7">&nbsp;</td></tr>
				<tr><td colspan="2"><strong>Dealing Merchant :</strong></td><td colspan="5">&nbsp;&nbsp;&nbsp;<strong><? echo $dealing_marchant[$row[csf('dealing_marchant')]]; ?></strong></td></tr>
                <tr>
                    <td width="30" align="center"><strong>SL</strong></td>
                    <td width="200" align="center"><strong>Task Name</strong></td>
                    <td width="200" align="center"><strong>Buyer</strong></td>
                    <td width="100" align="center"><strong>Job No</strong></td>
                    <td width="100" align="center"><strong>Style Ref.</strong></td>
                    <td width="155" align="center"><strong>Order</strong></td>
                    <td width="75" align="center"><strong>Ship Date</strong></td>
                </tr>
				<?
                	$i=0;
                	$sql_dtls="select a.id,a.task_number,b.buyer_name,a.job_no,a.po_number_id,a.shipment_date,b.style_ref_no from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_finish_date='".$prev_date."' and b.dealing_marchant='".$row[csf('dealing_marchant')]."' and a.actual_finish_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.task_finish_date";
					$nameArray_dtls=sql_select($sql_dtls);
					foreach($nameArray_dtls as $row_dtls)
					{
					$i++;
                ?>
                <tr>
                    <td align="center"><? echo $i; ?></td>
                    <td><? echo $task_short_name[$row_dtls[csf('task_number')]]; ?></td>
                    <td><? echo $buyer_library[$row_dtls[csf('buyer_name')]]; ?></td>
                    <td><? echo $row_dtls[csf('job_no')]; ?></td>
                    <td><? echo $row_dtls[csf('style_ref_no')]; ?></td>
                    <td><? echo $po_number[$row_dtls[csf('po_number_id')]]; ?></td> 
                    <td align="center"><?  echo change_date_format($row_dtls[csf('shipment_date')]); ?></td>
                </tr>
				<?
					}
					}
					if($tot_rows1==0)
					{
					?>
						<tr><td colspan="7" align="center"><font size="+1"; color="#FF0000"><strong>NO ENTRY FOUND</strong></font></td></tr>
					<?	
					}
                ?>
			</table>
		</td>
	</tr>
</table>
<?
	/*$to="";
	$sql = "SELECT c.email_address FROM mail_group_mst a, mail_group_child b, user_mail_address c where b.mail_group_mst_id=a.id and a.mail_item=2 and b.mail_user_setup_id=c.id and a.company_id=$compid";
	$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
	while( $row = mysql_fetch_assoc( $result ) ) 
	{
		if ($to=="")  $to=$row['email_address']; else $to=$to.", ".$row['email_address']; 
	}
	$subject="Total Activities of ( Date :".date("d-m-Y", $a).")";
	//$subject="Yesterday  total activities";
	$message="";
	$message=ob_get_contents();
	ob_clean();
	$header=mail_header();
	
	if (mail($to,$subject,$message,$header))
		echo "****Mail Sent.---".date("Y-m-d");
	else
		echo "****Mail Not Sent.---".date("Y-m-d");
		die;*/
		ob_start();
?> 

<table width="1020">
    <tr>
    	<td height="30" valign="top" align="left">Dear Sir,</td>
    </tr>
    <tr>
    	<td valign="top" align="left"></td>
    </tr>
    <tr>
    	<td height="40" valign="top" align="left">Total Pending Mail</td>
    </tr>
    <tr>
    	<td valign="top" align="left">
    		<table width="100%" cellpadding="0" cellspacing="0" border="1">
                <tr>
                    <td colspan="7" height="40" align="center"><strong>Total Task Start Pending As On Today</strong></td>
                </tr>
				<?
                	$sql_mst="select b.dealing_marchant from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_start_date <='".$current_date."' and a.actual_start_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.dealing_marchant";
					$nameArray_mst=sql_select($sql_mst);
					$tot_rows1=count($nameArray_mst);
					foreach($nameArray_mst as $row)
					{
						$j++;
                ?>
                <tr><td height="30" valign="top" colspan="7">&nbsp;</td></tr>
				<tr><td colspan="2"><strong>Dealing Merchant :</strong></td><td colspan="5">&nbsp;&nbsp;&nbsp;<strong><? echo $dealing_marchant[$row[csf('dealing_marchant')]]; ?></strong></td></tr>
                <tr>
                    <td width="30" align="center"><strong>SL</strong></td>
                    <td width="200" align="center"><strong>Task Name</strong></td>
                    <td width="200" align="center"><strong>Buyer</strong></td>
                    <td width="100" align="center"><strong>Job No</strong></td>
                    <td width="100" align="center"><strong>Style Ref.</strong></td>
                    <td width="155" align="center"><strong>Order</strong></td>
                    <td width="75" align="center"><strong>Ship Date</strong></td>
                </tr>
				<?
                	$i=0;
                	$sql_dtls="select a.id,a.task_number,b.buyer_name,a.job_no,a.po_number_id,a.shipment_date,b.style_ref_no from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_start_date <='".$current_date."' and b.dealing_marchant='".$row[csf('dealing_marchant')]."' and a.actual_start_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.task_start_date";
					$nameArray_dtls=sql_select($sql_dtls);
					foreach($nameArray_dtls as $row_dtls)
					{
					$i++;
                ?>
                <tr>
                    <td align="center"><? echo $i; ?></td>
                    <td><? echo $task_short_name[$row_dtls[csf('task_number')]]; ?></td>
                    <td><? echo $buyer_library[$row_dtls[csf('buyer_name')]]; ?></td>
                    <td><? echo $row_dtls[csf('job_no')]; ?></td>
                    <td><? echo $row_dtls[csf('style_ref_no')]; ?></td>
                    <td><? echo $po_number[$row_dtls[csf('po_number_id')]]; ?></td> 
                    <td align="center"><?  echo change_date_format($row_dtls[csf('shipment_date')]); ?></td>
                </tr>
				<?
					}
					}
					if($tot_rows1==0)
					{
					?>
						<tr><td colspan="7" align="center"><font size="+1"; color="#FF0000"><strong>NO ENTRY FOUND</strong></font></td></tr>
					<?	
					}
                ?>
			</table>
		</td>
	</tr>
</table>
<?
	/*$to="";
	$sql = "SELECT c.email_address FROM mail_group_mst a, mail_group_child b, user_mail_address c where b.mail_group_mst_id=a.id and a.mail_item=2 and b.mail_user_setup_id=c.id and a.company_id=$compid";
	$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
	while( $row = mysql_fetch_assoc( $result ) ) 
	{
		if ($to=="")  $to=$row['email_address']; else $to=$to.", ".$row['email_address']; 
	}
	$subject="Total Activities of ( Date :".date("d-m-Y", $a).")";
	//$subject="Yesterday  total activities";
	$message="";
	$message=ob_get_contents();
	ob_clean();
	$header=mail_header();
	
	if (mail($to,$subject,$message,$header))
		echo "****Mail Sent.---".date("Y-m-d");
	else
		echo "****Mail Not Sent.---".date("Y-m-d");
		die;*/
		ob_start();
?> 


<table width="1020">
    <tr>
    	<td height="30" valign="top" align="left">Dear Sir,</td>
    </tr>
    <tr>
    	<td valign="top" align="left"></td>
    </tr>
    <tr>
    	<td height="40" valign="top" align="left">Total Pending Mail</td>
    </tr>
    <tr>
    	<td valign="top" align="left">
    		<table width="100%" cellpadding="0" cellspacing="0" border="1">
                <tr>
                    <td colspan="7" height="40" align="center"><strong>Total Task Completion Pending As On Today</strong></td>
                </tr>
				<?
                	$sql_mst="select b.dealing_marchant from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_finish_date <='".$current_date."' and a.actual_finish_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.dealing_marchant";
					$nameArray_mst=sql_select($sql_mst);
					$tot_rows1=count($nameArray_mst);
					foreach($nameArray_mst as $row)
					{
						$j++;
                ?>
                <tr><td height="30" valign="top" colspan="7">&nbsp;</td></tr>
				<tr><td colspan="2"><strong>Dealing Merchant :</strong></td><td colspan="5">&nbsp;&nbsp;&nbsp;<strong><? echo $dealing_marchant[$row[csf('dealing_marchant')]]; ?></strong></td></tr>
                <tr>
                    <td width="30" align="center"><strong>SL</strong></td>
                    <td width="200" align="center"><strong>Task Name</strong></td>
                    <td width="200" align="center"><strong>Buyer</strong></td>
                    <td width="100" align="center"><strong>Job No</strong></td>
                    <td width="100" align="center"><strong>Style Ref.</strong></td>
                    <td width="155" align="center"><strong>Order</strong></td>
                    <td width="75" align="center"><strong>Ship Date</strong></td>
                </tr>
				<?
                	$i=0;
                	$sql_dtls="select a.id,a.task_number,b.buyer_name,a.job_no,a.po_number_id,a.shipment_date,b.style_ref_no from tna_process_mst a, wo_po_details_master b where a.job_no=b.job_no and a.task_finish_date <='".$current_date."' and b.dealing_marchant='".$row[csf('dealing_marchant')]."' and a.actual_finish_date='0000-00-00' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.task_finish_date";
					$nameArray_dtls=sql_select($sql_dtls);
					foreach($nameArray_dtls as $row_dtls)
					{
					$i++;
                ?>
                <tr>
                    <td align="center"><? echo $i; ?></td>
                    <td><? echo $task_short_name[$row_dtls[csf('task_number')]]; ?></td>
                    <td><? echo $buyer_library[$row_dtls[csf('buyer_name')]]; ?></td>
                    <td><? echo $row_dtls[csf('job_no')]; ?></td>
                    <td><? echo $row_dtls[csf('style_ref_no')]; ?></td>
                    <td><? echo $po_number[$row_dtls[csf('po_number_id')]]; ?></td> 
                    <td align="center"><?  echo change_date_format($row_dtls[csf('shipment_date')]); ?></td>
                </tr>
				<?
					}
					}
					if($tot_rows1==0)
					{
					?>
						<tr><td colspan="7" align="center"><font size="+1"; color="#FF0000"><strong>NO ENTRY FOUND</strong></font></td></tr>
					<?	
					}
                ?>
			</table>
		</td>
	</tr>
</table>
<?
	/*$to="";
	$sql = "SELECT c.email_address FROM mail_group_mst a, mail_group_child b, user_mail_address c where b.mail_group_mst_id=a.id and a.mail_item=2 and b.mail_user_setup_id=c.id and a.company_id=$compid";
	$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
	while( $row = mysql_fetch_assoc( $result ) ) 
	{
		if ($to=="")  $to=$row['email_address']; else $to=$to.", ".$row['email_address']; 
	}
	$subject="Total Activities of ( Date :".date("d-m-Y", $a).")";
	//$subject="Yesterday  total activities";
	$message="";
	$message=ob_get_contents();
	ob_clean();
	$header=mail_header();
	
	if (mail($to,$subject,$message,$header))
		echo "****Mail Sent.---".date("Y-m-d");
	else
		echo "****Mail Not Sent.---".date("Y-m-d");
		die;*/
		ob_start();
?> 