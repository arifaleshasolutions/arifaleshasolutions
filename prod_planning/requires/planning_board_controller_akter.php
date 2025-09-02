<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

 
//--------------------------------------------------------------------------------------------

if ($action=="load_drop_down_store")
{	
	$data=explode("**",$data);
	if($data[1]==2) $disable=1; else $disable=0; 
	echo create_drop_down( "cbo_store_name", 100, "select a.id,a.store_name from lib_store_location a,lib_store_location_category b where a.id=b.store_location_id and  a.status_active=1 and a.is_deleted=0 and a.company_id=$data[0] and b.category_type in(1)  order by a.store_name","id,store_name", 1, "-- All Store--", 0, "",$disable );  	 
	exit();
}

//load drop down supplier
if ($action=="load_drop_down_supplier")
{	  
	echo create_drop_down( "cbo_supplier", 120, "select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data' and b.party_type =2 and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name","id,supplier_name",0, "-- Select --", 0, "",0 );  	 
	exit();
}

if ($action=="eval_multi_select")
{
 	echo "set_multiselect('cbo_supplier','0','0','','0');\n";
	exit();
}

if($action=="generate_report")
{ 
				$process = array( &$_POST );
				extract(check_magic_quote_gpc( $process ));
				
				
				 
										$month_prev=add_month(date("Y-m-d",time()),-3);
										$month_next=add_month(date("Y-m-d",time()),8);
										
										$start_yr=date("Y",strtotime($month_prev));
										$end_yr=date("Y",strtotime($month_next));
										
										
											$manufacturing_company= return_field_value("LISTAGG(comp.id, ', ') WITHIN GROUP (ORDER BY comp.id) company","lib_company comp", "comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 $company_cond","company");
										
										
										
										
										
					$sql_mst="Select distinct yc.id as id,yc.YARN_COUNT as YARN_COUNT
											 From LIB_YARN_COUNT yc,PRODUCT_DETAILS_MASTER pm, inv_transaction tn,INV_RECEIVE_MASTER yr
											 Where pm.YARN_COUNT_ID=yc.id 
											 and yr.ID=tn.MST_ID and yr.ITEM_CATEGORY=1 and yr.is_deleted=0 and yr.status_active=1
											 And tn.PROD_ID=pm.id
											 --and yc.id in (1,2,3,4,5,6,7,8,9,10)
											 and yc.is_deleted=0 and yc.status_active=1 
											 and pm.is_deleted=0 and pm.status_active=1 
											 and tn.is_deleted=0 and tn.status_active=1
											 and tn.ITEM_CATEGORY=pm.ITEM_CATEGORY_ID
											 and pm.ITEM_CATEGORY_ID=1
											  and to_char(tn.TRANSACTION_DATE,'YYYY-MM-DD') like '2015-03%'
											 order by 1";				
						  // echo $sql_mst;
					$nameArray_mst=sql_select($sql_mst);
									$e=0;
								
									foreach($nameArray_mst as $row)				
									{   
											$yr_mon_part[$e]=$row[csf('YARN_COUNT')];								
											//echo $e;
										$e++;
										
									}
									
										$i=1;  
										
											
										
										foreach($yr_mon_part as $key=>$val)
										{
											if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
										
											  $sql="Select distinct nvl(round(avg(decode(yr.CURRENCY_ID,2,tn.ORDER_RATE,tn.ORDER_RATE/78.3)),4),0) confpoval
									 From LIB_YARN_COUNT yc,PRODUCT_DETAILS_MASTER pm, inv_transaction tn,INV_RECEIVE_MASTER yr 
									 Where pm.YARN_COUNT_ID=yc.id and yr.ID=tn.MST_ID and yr.ITEM_CATEGORY=1 and yr.is_deleted=0 and yr.status_active=1
									 And tn.PROD_ID=pm.id
									 and tn.ITEM_CATEGORY=pm.ITEM_CATEGORY_ID
									 and pm.ITEM_CATEGORY_ID=1
									 and yc.is_deleted=0 and yc.status_active=1 
									 and pm.is_deleted=0 and pm.status_active=1 
									 and tn.is_deleted=0 and tn.status_active=1
									 and yc.YARN_COUNT='".$val."'
									 and pm.COMPANY_ID in($manufacturing_company) 
									  and to_char(tn.TRANSACTION_DATE,'YYYY-MM-DD') like '2015-03%'
									  order by 1 ";
											//echo $sql ;
											//echo $val;
											$result=sql_select($sql);
											
			 
											$confPoVal=0;
											foreach($result as $row)
											{ 
												
												$confPoVal+=$row[csf('confpoval')]; 
												
											}
											
											$conf_tot_for_graph_stack_val[$key]=$confPoVal;
											
											
											$totQty=$confPoVal;
											$tot_for_graph[$key]=$totQty;
											
											//echo '<tr bgcolor="'.$bgcolor.'" onClick="change_color('."'tr_".$i."','".$bgcolor."'".')" id="tr_'.$i.'">';
											
											
											
										
											
											$i++;
										}
									?>
						
						 
				<?
				
					$date=date("Y",time());
					$month_prev=add_month(date("Y-m-d",time()),-3);
					//echo $month_prev;
					$month_next=add_month(date("Y-m-d",time()),8);
					//echo $month_next;
					
					$start_yr=date("Y",strtotime($month_prev));
					$end_yr=date("Y",strtotime($month_next));
					
				  
				  $sql_mst1="Select distinct yc.id as id,yc.YARN_COUNT as YARN_COUNT
											 From LIB_YARN_COUNT yc,PRODUCT_DETAILS_MASTER pm, inv_transaction tn,INV_RECEIVE_MASTER yr
											 Where pm.YARN_COUNT_ID=yc.id 
											 and yr.ID=tn.MST_ID and yr.ITEM_CATEGORY=1 and yr.is_deleted=0 and yr.status_active=1
											 And tn.PROD_ID=pm.id
											 --and yc.id in (1,2,3,4,5,6,7,8,9,10)
											 and yc.is_deleted=0 and yc.status_active=1 
											 and pm.is_deleted=0 and pm.status_active=1 
											 and tn.is_deleted=0 and tn.status_active=1
											 and tn.ITEM_CATEGORY=pm.ITEM_CATEGORY_ID
											 and pm.ITEM_CATEGORY_ID=1
											  and to_char(tn.TRANSACTION_DATE,'YYYY-MM-DD') like '2015-03%'
											 order by 1";				
			
					$nameArray_mst1=sql_select($sql_mst1);
								   
									$catg="[";
									
									foreach($nameArray_mst1 as $row1)				
									{   
											$catg .="'".$row1[csf('YARN_COUNT')]."',"; 						
									
									}
								$v_strlen=strlen($catg);
								$v_catg=substr($catg,0,$v_strlen-1);	
								$v_catg .="]";	
								$catg=$v_catg;
								//echo $catg.'akter';
								//$catg .="'".date("M",strtotime($yr_mon_part[$i]))."']";
					
					
					$sql_comp=sql_select("select comp.id as id, comp.company_name,company_short_name from lib_company comp where comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.id asc");
					$k=1;
					
					foreach($sql_comp as $row_comp)
					{
						
						if ($capacity!="")$capacity=$capacity.", ".$row_comp[csf('company_short_name')];
						else $capacity="Average Yarn Rate: ".$row_comp[csf('company_short_name')];
						$cname=$row_comp[csf('company_name')];
						
						 $sql_mst2="Select distinct yc.id as id,yc.YARN_COUNT as YARN_COUNT
											 From LIB_YARN_COUNT yc,PRODUCT_DETAILS_MASTER pm, inv_transaction tn,INV_RECEIVE_MASTER yr
											 Where pm.YARN_COUNT_ID=yc.id 
											 and yr.ID=tn.MST_ID and yr.ITEM_CATEGORY=1 and yr.is_deleted=0 and yr.status_active=1
											 And tn.PROD_ID=pm.id
											 --and yc.id in (1,2,3,4,5,6,7,8,9,10)
											 and yc.is_deleted=0 and yc.status_active=1 
											 and pm.is_deleted=0 and pm.status_active=1 
											 and tn.is_deleted=0 and tn.status_active=1
											 and tn.ITEM_CATEGORY=pm.ITEM_CATEGORY_ID
											 and pm.ITEM_CATEGORY_ID=1
											  and to_char(tn.TRANSACTION_DATE,'YYYY-MM-DD') like '2015-03%'
											 order by 1";				
			
					$nameArray_mst2=sql_select($sql_mst2);
								
									
						foreach($nameArray_mst2 as $row2)				
						{   
									
							$value=0;
							 $year_field="to_char(tn.TRANSACTION_DATE,'YYYY-MM-DD')";
							
							$sql="  Select distinct nvl(round(avg(decode(yr.CURRENCY_ID,2,tn.ORDER_RATE,tn.ORDER_RATE/78.3)),4),0) povalue
									 From LIB_YARN_COUNT yc,PRODUCT_DETAILS_MASTER pm, inv_transaction tn,INV_RECEIVE_MASTER yr 
									 Where pm.YARN_COUNT_ID=yc.id and yr.ID=tn.MST_ID and yr.ITEM_CATEGORY=1 and yr.is_deleted=0 and yr.status_active=1
									 And tn.PROD_ID=pm.id
									 and tn.ITEM_CATEGORY=pm.ITEM_CATEGORY_ID
									 and pm.ITEM_CATEGORY_ID=1
									 and yc.is_deleted=0 and yc.status_active=1 
									 and pm.is_deleted=0 and pm.status_active=1 
									 and tn.is_deleted=0 and tn.status_active=1
									 and yc.YARN_COUNT='".$row2[csf('YARN_COUNT')]."'
									  --and yc.id='1'	
									 and pm.COMPANY_ID='".$row_comp[csf('id')]."'	
									 and to_char(tn.TRANSACTION_DATE,'YYYY-MM-DD') like '2015-03%'					
							";
							//echo $sql;
							
							$row=sql_select($sql);
							$value=$row[0][csf('povalue')];
							
						}
						 
						 $k++;
					}
					
					
					$data_val_stck .="[{ name: 'Avg', data:[";
					
					foreach($tot_for_graph as $key=>$value )
					{
						$data_val_stck .=number_format( $conf_tot_for_graph_stack_val[$key],0,'.','').","; 			
					}
					 
								$v_strlen_data_val_stck=strlen($data_val_stck);
								$v_data_val_stck=substr($data_val_stck,0,$v_strlen_data_val_stck-1);
								
								$data_val_stck=$v_data_val_stck;
					
					 $data_val_stck .="], stack: 'Avg', color: 'green'}] ";
				 
		echo $data_val_stck."**".$capacity."**".$catg;	  
	}
   

?>

