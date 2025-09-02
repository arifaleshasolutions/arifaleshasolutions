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
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
echo load_html_head_contents("Order Info","../../", 1, 1, $unicode,1,'');
?>	
</head>
<body>
<?
/*class jobs {
	protected $id;
	protected $garments_nature;
	protected $quotation_id;
	protected $job_no;
	protected $job_no_prefix;
	protected $job_no_prefix_num;
	protected $company_name;
	protected $buyer_name;
	protected $location_name;
	protected $style_ref_no;
	protected $style_description;
	protected $product_dept;
	protected $product_code;
	protected $pro_sub_dep;
	protected $currency_id;
	protected $agent_name;
	protected $client_id;
	protected $order_repeat_no;
	protected $region;
	protected $product_category;
	protected $team_leader;
	protected $dealing_marchant;
	protected $packing;
	protected $remarks;
	protected $ship_mode;
	protected $order_uom;
	protected $gmts_item_id;
	protected $set_break_down;
	protected $total_set_qnty;
	protected $set_smv;
	protected $season;
	protected $is_deleted;
	protected $status_active;
	protected $inserted_by;
	protected $insert_date;
	
	const DEFAULT_COLUMN_NAME = 'id, garments_nature, quotation_id, job_no, job_no_prefix, job_no_prefix_num, company_name, buyer_name, location_name, style_ref_no, style_description, product_dept, product_code, pro_sub_dep, currency_id, agent_name, client_id, order_repeat_no, region, product_category, team_leader, dealing_marchant, packing, remarks, ship_mode, order_uom, gmts_item_id, set_break_down, total_set_qnty, set_smv, season, factory_marchant, is_deleted, status_active, inserted_by, insert_date';
	private $_query='';
	private $_columnName='';
	private $_condition='';
	private $_orderBy='';
	private $_groupBy='';
	private $_dataArray='';
	
	function __construct($columnName = self::DEFAULT_COLUMN_NAME){
		 $this->setField($columnName);
	}
	
	public function setField($columnName){
        $this->_columnName = $columnName;
		return $this;
    }
	public function getField(){
       return  $this->_columnName;
    }
	
	public function setWhere($data){
		$this->_condition=" WHERE ".$data;
		return $this;
	}
	public function setGroupBy($data){
		$this->_groupBy.=" GROUP BY ".$data;
		return $this;
	}
	public function setOrderBy($data){
		$this->_orderBy.=' ORDER BY '.$data;
		return $this;
	}
	
	public function showQuery(){
		  $this->_buildQuery();
		  return $this->_query;
	}
	
	private function _buildQuery($data){
		$this->_query.='SELECT '.$this->_columnName.' FROM wo_po_details_master '.$this->_condition.$this->_groupBy.$this->_orderBy;
	}
	public function setData() {
		$this->_buildQuery();
		$this->_dataArray=sql_select($this->_query);
		return $this;
	}
	public function getData() {
		return $this->_dataArray;
	}
	public function getArrayData(array $data) {
		$ss=array();
		foreach($this->_dataArray as $row){
			$ss[$row[csf($data[0])]]=$row[csf($data[1])];
		}
		return $ss;
	}
}

$dd= new jobs();
$d=$dd->setField('id,job_no,buyer_name, sum(job_quantity) as job_quantity')
      ->setWhere('id in (2003,2004,2005)')
	  ->setGroupBy('id, job_no, buyer_name')
	  ->setOrderBy('id desc')
	  ->setData()
	  ->getData();
	  
$c=$dd
   ->getArrayData(array("job_no","buyer_name"));
   
echo "<pre>"; */
//print_r($d);
//print_r($c);
//print_r($dd);



class yarn{
	private $_dataArray='';
	private $_query="";
	private $_jobs='';
	
	private  function GmtsitemRatioArr(){
		$_GmtsitemRatioArray=array();
		$_GmtsitemRatioSql=sql_select("select job_no,gmts_item_id,set_item_ratio from wo_po_details_mas_set_details where job_no in(".$this->_jobs.")");
		foreach($_GmtsitemRatioSql as $GmtsitemRatioSqlRow)
		{
		$_GmtsitemRatioArray[$GmtsitemRatioSqlRow[csf('job_no')]][$GmtsitemRatioSqlRow[csf('gmts_item_id')]]=$GmtsitemRatioSqlRow[csf('set_item_ratio')];	
		}
		return $_GmtsitemRatioArray; 
	}
	private function CostingPerArr(){
		return  $_CostingPerArr=return_library_array( "select job_no,costing_per from wo_pre_cost_mst where job_no in(".$this->_jobs.")", "job_no", "costing_per");
	}
	
	
	function __construct($jobs){
		$this->_jobs=$jobs;
		$this->_query="select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.id as yarn_id,f.cons_qnty,f.avg_cons_qnty,f.rate,f.amount   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_yarn_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and  c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and d.id=f.fabric_cost_dtls_id   and e.cons !=0  and  a.job_no in($jobs) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 order by b.id,pre_cost_dtls_id";
		 $this->setData();
	}
	
	public function setData() {
		$this->_dataArray=sql_select($this->_query);
		return $this;
	}
	
	public function getData() {
		return $this->_dataArray;
	}
	
	private function costingPer($costingPer){
	    $costingPerQty=12;
		if($costingPer==1)
		{
		$this->costingPerQty=12	;
		}
		if($costingPer==2)
		{
		$this->costingPerQty=1;	
		}
		if($costingPer==3)
		{
		$this->costingPerQty=24	;
		}
		if($costingPer==4)
		{
		$this->costingPerQty=36	;
		}
		if($costingPer==5)
		{
		$this->costingPerQty=48	;
		}	
		return $costingPerQty;
	}
	private function calculateYarnQty($plan_cut_qnty,$costingPerQty,$set_item_ratio,$cons_qnty){
	  return $reqyarnqnty =def_number_format(($plan_cut_qnty/($costingPerQty*$set_item_ratio))*$cons_qnty,5,"");	
	}
	
	private function calculateYarnAmount($reqyarnqnty,$rate){
	 return $yarnamount=def_number_format($reqyarnqnty*$rate,5,"");
	}
	// job wise
	private function setJobWiseYarnQty(){
		$jobNo='';
		$itemNumberId='';
		$planPutQnty=0;
		$consQnty=0;
		$gmtsitemRatioArray=$this->GmtsitemRatioArr();
		$costingPerArray=$this->CostingPerArr();
		$jobWiseYarnQty=array();
		foreach($this->_dataArray as $row)
		{
			$jobNo=$row[csf('job_no')];
			$itemNumberId=$row[csf('item_number_id')];
			$planPutQnty=$row[csf('plan_cut_qnty')];
			$consQnty=$row[csf('cons_qnty')];
			$costingPerQty=$this->costingPer($costingPerArray[$jobNo]);
			$set_item_ratio=$gmtsitemRatioArray[$jobNo][$itemNumberId];
			
			$reqyarnqnty =$this->calculateYarnQty($planPutQnty,$costingPerQty,$set_item_ratio,$consQnty);
			$jobWiseYarnQty[$jobNo]+=$reqyarnqnty;
		}
		return $jobWiseYarnQty;
	}
	
	public function getJobWiseYarnQty($jobNo){
		$jobWiseYarnQty=$this->setJobWiseYarnQty();
		return $jobWiseYarnQty[$jobNo];
	}
	
	private function setJobWiseYarnAmount(){
		$jobNo='';
		$itemNumberId='';
		$planPutQnty=0;
		$consQnty=0;
		$rate=0;
		$gmtsitemRatioArray=$this->GmtsitemRatioArr();
		$costingPerArray=$this->CostingPerArr();
		$jobWiseYarnamount=array();
		foreach($this->_dataArray as $row)
		{
			$jobNo=$row[csf('job_no')];
			$itemNumberId=$row[csf('item_number_id')];
			$planPutQnty=$row[csf('plan_cut_qnty')];
			$consQnty=$row[csf('cons_qnty')];
			$rate=$row[csf("rate")];
			
			$costingPerQty=$this->costingPer($costingPerArray[$jobNo]);
			$set_item_ratio=$gmtsitemRatioArray[$jobNo][$itemNumberId];
			$reqyarnqnty =$this->calculateYarnQty($planPutQnty,$costingPerQty,$set_item_ratio,$consQnty);
			$yarnamount=$this->calculateYarnAmount($reqyarnqnty,$rate);
			$jobWiseYarnamount[$jobNo]+=$yarnamount;
		}
		return $jobWiseYarnamount;
	}
	
	public function getJobWiseYarnAmount($jobNo){
		$jobWiseYarnAmount=$this->setJobWiseYarnAmount();
		return $jobWiseYarnAmount[$jobNo];
	}
	
	// Order wise
	private function setOrderWiseYarnQty(){
		$jobNo='';
		$itemNumberId='';
		$planPutQnty=0;
		$consQnty=0;
		$poId='';
		$gmtsitemRatioArray=$this->GmtsitemRatioArr();
		$costingPerArray=$this->CostingPerArr();
		$orderWiseYarnQty=array();
		foreach($this->_dataArray as $row)
		{
			$jobNo=$row[csf('job_no')];
			$itemNumberId=$row[csf('item_number_id')];
			$planPutQnty=$row[csf('plan_cut_qnty')];
			$consQnty=$row[csf('cons_qnty')];
			$poId=$row[csf('id')];
			
			$costingPerQty=$this->costingPer($costingPerArray[$jobNo]);
			$set_item_ratio=$gmtsitemRatioArray[$jobNo][$itemNumberId];
			$reqyarnqnty =$this->calculateYarnQty($planPutQnty,$costingPerQty,$set_item_ratio,$consQnty);
			$orderWiseYarnQty[$poId]+=$reqyarnqnty;
		}
		return $orderWiseYarnQty;
	}
	
	public function getOrderWiseYarnQty($poId){
		$orderWiseYarnQty=$this->setOrderWiseYarnQty();
		return $orderWiseYarnQty[$poId];
	}
	
	private function setOrderWiseYarnAmount(){
		$jobNo='';
		$itemNumberId='';
		$planPutQnty=0;
		$consQnty=0;
		$poId='';
		$rate=0;
		$gmtsitemRatioArray=$this->GmtsitemRatioArr();
		$costingPerArray=$this->CostingPerArr();
		$orderWiseYarnamount=array();
		foreach($this->_dataArray as $row)
		{
			$jobNo=$row[csf('job_no')];
			$itemNumberId=$row[csf('item_number_id')];
			$planPutQnty=$row[csf('plan_cut_qnty')];
			$consQnty=$row[csf('cons_qnty')];
			$poId=$row[csf('id')];
			$rate=$row[csf("rate")];
			
			$costingPerQty=$this->costingPer($costingPerArray[$jobNo]);
			$set_item_ratio=$gmtsitemRatioArray[$jobNo][$itemNumberId];
			$reqyarnqnty =$this->calculateYarnQty($planPutQnty,$costingPerQty,$set_item_ratio,$consQnty);
			$yarnamount=$this->calculateYarnAmount($reqyarnqnty,$rate);
			$orderWiseYarnamount[$poId]+=$yarnamount;
		}
		return $orderWiseYarnamount;
	}
	
	public function getOrderWiseYarnAmount($order){
		$orderWiseYarnAmount=$this->setOrderWiseYarnAmount();
		return $orderWiseYarnAmount[$order];
	}
}
$jobs="'FAL-15-00657','FAL-15-00652','FAL-15-00650'";
$yarn= new yarn($jobs);
$job='FAL-15-00657';
echo $yarn->getJobWiseYarnQty($job);
echo "<br/>";
echo $yarn->getJobWiseYarnAmount($job);
echo "<br/>";
$job='FAL-15-00652';
echo $yarn->getJobWiseYarnQty($job);
echo "<br/>";
echo $yarn->getJobWiseYarnAmount($job);
echo "<br/>";
$job='FAL-15-00650';
echo $yarn->getJobWiseYarnQty($job);
echo "<br/>";
echo $yarn->getJobWiseYarnAmount($job);
echo "<br/>";
//$order='5545';
//echo $yarn->getOrderWiseYarnQty($order);
//echo "<br/>";
//echo $yarn->getOrderWiseYarnAmount($order);
//echo "<br/>";
?>
</body>
</html>