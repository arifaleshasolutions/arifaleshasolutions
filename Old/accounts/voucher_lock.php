<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create shareholder profile
Functionality	:	
JS Functions	:
Created by		:	CTO 
Creation date 	: 	06.03.2013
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
echo load_html_head_contents("Voucher Lock/Unlock", "../", 1, 1,$unicode,'','');
?>	
<script>
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php"; 
var permission='<? echo $permission; ?>';

</script>
</head>

<body onLoad="set_hotkey()">
<div align="center" style="width:100%;">
	<? echo load_freeze_divs ("../",$permission);  ?>
    
        <form name="voucher_lock_1" id="voucher_lock_1" autocomplete="off">
            <fieldset style="width:1000px;height:100px;;">
          	   <div style="width:1000px;"> 
                  <div style="width:1000px;float:left;">
        <table width="900px" cellpadding="0" cellspacing="2" align="center" id="voucher_lock_table1">
            <tr>
                <td align="center" height="20" valign="middle">
                <div id="messagebox" style="background:#F99" align="center"></div>
                </td>
            </tr>
        	<tr align="center">
            	<td>
                	<table class="rpt_table" rules="all" width="900px" id="voucher_lock_table2">
                    	<thead>
                        	<th width="200">Company</th>
                            <th width="250">Period</th>
                            <th width="200">Type</th>
                            <th width="200">Vr. Status</th>
                            <th></th>
                        </thead>
             </tr>
             <tr>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 160,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        
                    	<td >
                         <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"><strong>To</strong>
					  	 <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
					 	</td>
                        
                        <td width="200">
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 160,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                         </td>
                         
                        <td width="120">
                         <?php 
                         echo create_drop_down( "cbo_main_accounts_group", 160,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
                         ?> 
                        </td>
                        
                        <td>
                        <input type="button" name="show" id="show" onClick="" class="formbutton" style="width:100px" value="Show" />
                        </td>                           
               </tr>
               
                    </table>
                 </td>
             </tr>
              <tr>
                    <td width="950px"  height="10" id="data_panel" align="center">
                    	 <? echo load_month_buttons(1); ?>
                    </td>
                </tr>
         </table>
     </fieldset>
      <fieldset style="width:1000px" >
            <table cellpadding="0" cellspacing="0" width="1000px">
                <tr>
                    <td id="report_container">
                    
                    </td>
                </tr>
             </table>
                <div style="width:500px; float:right;" id="all_jr_list" ></div>
             </div>
  </fieldset>
  </form>
  
     
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>