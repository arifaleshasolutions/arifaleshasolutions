<?php


$DB_SERVER		= "localhost";		// Database Server ID
$DB_LOGIN		= "root";			// Database UserName
$DB_PASSWORD	= "";				// Database Password
$DB				= "hrm_rnd";  	// Database containing the tables  fariha_250313, 
$HTTP_HOST		= "localhost";		// HTTP Host

$link = mysql_pconnect( $DB_SERVER, $DB_LOGIN, $DB_PASSWORD );
mysql_select_db( $DB );


$log_sql = mysql_query( "SELECT * FROM  user_priv_mst where main_menu_id=1" );
while( $r_log = mysql_fetch_array( $log_sql ) )
{
	echo $r_log[id]."<br>";
}

?>
 
<table>
	<tr>
    	<td align="left"><font face="C39HrP24DhTt" size="9">25425425425425</font></td>
    </tr>
</table>