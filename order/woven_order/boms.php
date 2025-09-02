<?
/*--------------------------------------------Comments----------------
Version (MySql)          :  V1
Version (Oracle)         :  V1
Converted by             :  MONZU
Converted Date           :  
Purpose			         : 	This form will create Bom Process
Functionality	         :	
JS Functions	         :
Created by		         :	Monzu 
Creation date 	         : 	17-11-2014
Requirment Client        : 
Requirment By            : 
Requirment type          : 
Requirment               : 
Affected page            : 
Affected Code            :                   
DB Script                : 
Updated by 		         : 		
Update date		         : 		   
QC Performed BY	         :		
QC Date			         :	
Comments		         :
----------------------------------------------------------------------*/
session_start();
//if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
echo load_html_head_contents("Order Info","../../", 1, 1, $unicode,1,'');
?>	
</head>
<body>
<?
class boms {
	private $shipment_date="and c.country_ship_date >= '01-Feb-2015'";
	public $po_cond_in='';
	public $job_cond_in='';
	public $po_arr=array();
	public $job_arr=array();
	private $sql_po_data='';
	public $gmtsitem_ratio_array='';
	private $gmtsitem_ratio_sql=array();
	public $costing_per_arr='';
	private $sql_po='select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,d.fabric_source   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no  and b.id=c.po_break_down_id $shipment_date and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1  and c.is_deleted=0 and c.status_active=1 order by b.id,pre_cost_dtls_id';
	
	function __construct(){
		$this->setData();
		$this->setPoCond();
		$this->setJobCond();
		$this->setGmtsItemRatio();
		$this->setCostPer();
	}
	
	private function setData() {
		$this->sql_po_data=sql_select($this->sql_po);
		foreach($this->sql_po_data as $sql_po_row)
		{
			$this->po_arr[$sql_po_row[csf('id')]]=$sql_po_row[csf('id')];
			$this->job_arr[$sql_po_row[csf('job_no')]]="'".$sql_po_row[csf('job_no')]."'";
		}
	}
	
	private function setPoCond(){
		if(count($this->po_arr)>0){
		$po_id=array_chunk($this->po_arr,1000, true);
		$ji=0;
		   foreach($po_id as $key=> $value){
			   if($ji==0){
					$this->po_cond_in="and po_break_down_id in(".implode(",",$value).")"; 
			   }
			   else{
					$this->po_cond_in.=" or po_break_down_id in(".implode(",",$value).")";
			   }
			   $ji++;
		   }
		}
	}
	
	private function setJobCond(){
		if(count($this->po_arr)>0){
		$job_no=array_chunk($this->job_arr,1000, true);
		$ji=0;
		   foreach($job_no as $key=> $value){
			   if($ji==0){
					$this->job_cond_in="job_no in(".implode(",",$value).")"; 
			   }
			   else{
					$this->job_cond_in.=" or job_no in(".implode(",",$value).")";
			   }
			   $ji++;
		   }
		}
	}
	
	private function setGmtsItemRatio(){
		$this->gmtsitem_ratio_sql=sql_select("select job_no,gmts_item_id,set_item_ratio from wo_po_details_mas_set_details where ". $this->job_cond_in);
		foreach($this->gmtsitem_ratio_sql as $gmtsitem_ratio_sql_row)
		{
			$this->gmtsitem_ratio_array[$gmtsitem_ratio_sql_row[csf('job_no')]][$gmtsitem_ratio_sql_row[csf('gmts_item_id')]]=$gmtsitem_ratio_sql_row[csf('set_item_ratio')];	
		}
	}
	
	private function setCostPer(){
	$this->costing_per_arr=return_library_array( "select job_no,costing_per from wo_pre_cost_mst where ". $this->job_cond_in, "job_no", "costing_per");
	}
	
	public function getCostPer($job){
		$costing_per_qty=0;
		$costing_per=$this->costing_per_arr[$job];
		if($costing_per==1){
		$costing_per_qty=12	;
		}
		if($costing_per==2){
		$costing_per_qty=1;	
		}
		if($costing_per==3){
		$costing_per_qty=24	;
		}
		if($costing_per==4){
		$costing_per_qty=36	;
		}
		if($costing_per==5){
		$costing_per_qty=48	;
		}
		return $costing_per_qty;
	}
}
//$bom=new boms();
//print_r(  $bom->gmtsitem_ratio_array);

class bomsFabric extends boms {
	
	public $job_cond_in='';
	public $cons_arr='';
	public $fabricData='';
	function __construct(){
		parent::__construct();
		$this->setJobCond();
		$this->setConsData();
		$this->setFabricData();
	}
	
	private function setJobCond(){
		if(count($this->job_arr)>0){
		$job_no=array_chunk($this->job_arr,1000, true);
		$ji=0;
		   foreach($job_no as $key=> $value){
			   if($ji==0){
					$this->job_cond_in=" and a.job_no in(".implode(",",$value).")"; 
			   }
			   else{
					$this->job_cond_in.=" or a.job_no in(".implode(",",$value).")";
			   }
			   $ji++;
		   }
		}
	}
	
	private function setConsData() {
	$sql_po_data=sql_select("select
    a.job_no,
    b.po_break_down_id,
    a.id as pre_cost_fabric_cost_dtls_id,
    a.item_number_id,
    a.fab_nature_id,
    b.color_size_table_id,
    b.color_number_id,
    b.gmts_sizes as size_number_id,
    b.cons,
    b.requirment,
    a.rate 
	FROM
    wo_pre_cost_fabric_cost_dtls a,
    wo_pre_cos_fab_co_avg_con_dtls b
WHERE
    a.job_no=b.job_no and
    a.id=b.pre_cost_fabric_cost_dtls_id ". $this->job_cond_in." and
    a.status_active=1 and a.is_deleted=0
    order by a.id");
		foreach($sql_po_data as $cons_row)
		{
			$this->cons_arr[$cons_row[csf('job_no')]][$cons_row[csf('po_break_down_id')]][$cons_row[csf('pre_cost_fabric_cost_dtls_id')]][$cons_row[csf('item_number_id')]][$cons_row[csf('color_number_id')]][$cons_row[csf('size_number_id')]]['cons']=$cons_row[csf('cons')];
			
			$this->cons_arr[$cons_row[csf('job_no')]][$cons_row[csf('po_break_down_id')]][$cons_row[csf('pre_cost_fabric_cost_dtls_id')]][$cons_row[csf('item_number_id')]][$cons_row[csf('color_number_id')]][$cons_row[csf('size_number_id')]]['requirment']=$cons_row[csf('requirment')];
			
			$this->cons_arr[$cons_row[csf('job_no')]][$cons_row[csf('po_break_down_id')]][$cons_row[csf('pre_cost_fabric_cost_dtls_id')]][$cons_row[csf('item_number_id')]][$cons_row[csf('color_number_id')]][$cons_row[csf('size_number_id')]]['rate']=$cons_row[csf('rate')];
			
		}
	}
	
	private function setFabricData() {
	$this->fabricData=sql_select("select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,d.fabric_source   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no  and b.id=c.po_break_down_id $shipment_date and  a.job_no ". $this->job_cond_in." and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 order by b.id,pre_cost_dtls_id");
	}
	
	private function setJobLevelKnitGreyFabricData(){
		foreach($this->fabricData as $row){
			
		}
	}
	
	
	private function setJobLevelKnitFinishFabricData(){
		foreach($this->fabricData as $row){
		}
	}
	
	
}

$bomsFabric=new bomsFabric();
//print_r($bomsFabric->cons_arr);
?>
</body>
</html>