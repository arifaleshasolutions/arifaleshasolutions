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
class jobs {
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
		$this->setData(); 
		$this->getData(); 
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
	  ->setOrderBy('id desc');
	  //->setData() 
	  //->getData();
	  
$c=$dd->getArrayData(array("job_no","buyer_name"));
   
  echo "<pre>"; 
print_r($d);

print_r($c);

//print_r($dd);

?>
</body>
</html>